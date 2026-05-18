<?php 
use Bonfire\Users\Models\UserModel;
$userModel = new UserModel();

// Determine viewer's role once — used throughout the view
$user = auth()->user();
$currentUserId = $user->id;

$isGeneralManager = $user->inGroup('general_manager');
$hasAllAccess     = $user->can('leaves.all_access');
$isSuperAdmin     = $user->inGroup('superadmin');
$isAdmin          = $user->inGroup('admin');
$isCeo            = $user->inGroup('ceo');
$isHrManager      = $user->inGroup('hr_manager');

// Full control group (can act on any leave)
$fullControlGroup = $isSuperAdmin || $isAdmin || $isCeo || $isHrManager || $isGeneralManager;
?>

<?php $this->extend('master') ?>
<?php $this->section('main') ?>
<x-page-head>
    <div class="row align-items-center mb-4">
        <div class="col">
            <h2 class="mb-0"><?= lang('Hr.leaveTitle') ?></h2>
        </div>
        
        <div class="col-auto">
            <div class="btn-group" role="group">
                <button 
                    class="btn btn-outline-primary d-flex align-items-center gap-2"
                    hx-get="<?= url_to('leave-requestLeave', $employee->hash_id) ?>"
                    hx-target="#modals-container"
                    hx-trigger="click"
                    hx-swap="innerHTML"
                    _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                    <i data-lucide="calendar-plus" class="w-4 h-4"></i>
                    <?= lang('Hr.applicationForm') ?>
                </button>
                
                <?php if (auth()->user()->inGroup('superadmin') || 
                          auth()->user()->inGroup('admin') || 
                          auth()->user()->inGroup('ceo') || 
                          auth()->user()->inGroup('hr_manager') || 
                          auth()->user()->inGroup('general_manager') || 
                          auth()->user()->inGroup('hr_officer') 
                    ): ?>
                    <a href="<?= $adminLink . 'addLeaveBalance/' ?>" class="btn btn-outline-primary d-flex align-items-center gap-2" role="button">
                        <i data-lucide="plus-circle" class="w-4 h-4"></i>
                        <?= lang('Hr.manageBalance') ?>

                    </a>
                    <a href="<?= $adminLink . 'show/' ?>" class="btn btn-outline-primary d-flex align-items-center gap-2" role="button">
                        <i data-lucide="eye" class="w-4 h-4"></i>
                        <?= lang('Hr.overview') ?>
                    </a>
                    <a href="<?= $adminLink . 'requestLeaveBalance' ?>" class="btn btn-outline-primary d-flex align-items-center gap-2" role="button">
                        <i data-lucide="paper-plane" class="w-4 h-4"></i>
                        <?= lang('Hr.renewal') ?>
                    </a>
                    <?php elseif(auth()->user()->can('leaves.all_access')): ?>
                    <a href="<?= $adminLink . 'show/' ?>" class="btn btn-outline-primary d-flex align-items-center gap-2" role="button">
                        <i data-lucide="eye" class="w-4 h-4"></i>
                        <?= lang('Hr.overview') ?>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</x-page-head>

<?php
    if (empty($leaveBalance) || empty($leaveBalance->current_balance)) {
        $currentBalance = 'N/B';
    } else {
        $currentBalance = $leaveBalance->current_balance;
    }
?>

<div class="row">
    <!-- Annual Leave Balance Card -->
    <div class="col-md-4 pb-4">
        <div class="card h-100">
            <div class="card-body d-flex align-items-center">
                <div class="p-3 bg-success-subtle text-success rounded-circle me-4">
                    <i data-lucide="calendar-check"></i>
                </div>
                <div>
                    <h5 class="fs-2 text-dark mb-0"><?= $currentBalance ?></h5>
                    <h5 class="text-muted mb-1"><?= lang('Hr.annualLeaveBalance') ?></h5>
                </div>
            </div>
        </div>
    </div>

    <!-- Total Leave Requested This Year Card -->
    <div class="col-md-4 pb-4">
        <div class="card h-100">
            <div class="card-body d-flex align-items-center">
                <div class="p-3 bg-info-subtle text-info rounded-circle me-4">
                    <i data-lucide="file-text"></i>
                </div>
                <div>
                    <h5 class="fs-2 text-dark mb-0"><?= $totalRequest ?></h5>
                    <h5 class="text-muted mb-1"><?= lang('Hr.totalRequested') ?></h5>
                </div>
            </div>
        </div>
    </div>

    <!-- Pending Requests Card -->
    <div class="col-md-4 pb-4">
        <div class="card h-100">
            <div class="card-body d-flex align-items-center">
                <div class="p-3 bg-warning-subtle text-warning rounded-circle me-4">
                    <i data-lucide="clock"></i>
                </div>
                <div>
                    <h5 class="fs-2 text-dark mb-0"><?= $totalPendingRequest ?></h5>
                    <h5 class="text-muted mb-1"><?= lang('Hr.pendingRequests') ?></h5>
                </div>
            </div>
        </div>
    </div>
</div>


<x-admin-box>
    <div class="row">
        <div class="col-12">
            <div class="d-flex flex-row align-items-center justify-content-between rounded-3 overflow-hidden">
                <div class="d-flex align-items-center">
                    <div class="bg-success-subtle text-success rounded-circle me-4 p-3" style="min-width: 60px; min-height: 60px;">
                        <i data-lucide="calendar-range" style="width: 36px; height: 36px;"></i>
                    </div>
                    <div>
                        <h5 class="text-dark mb-0"><?= lang('Hr.viewYearlyPlan') ?></h5>
                        <small class="text-muted"><?= lang('Hr.viewAllRequests') ?></small>
                    </div>
                </div>
                   
                <?php if($leavePlan && $leaveType->renewed_date != date('m')): ?>
                    <button 
                        class="d-inline-flex align-items-center btn btn-primary px-4 py-2 rounded-pill"
                        hx-get="<?= $adminLink . 'showPlan/' . $employee->hash_id ?>"
                        hx-target="#modals-container"
                        hx-trigger="click"
                        hx-swap="innerHTML"
                        _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                        <?= lang('Hr.view') ?>
                    </button>
                <?php else: ?>
                    <?php if($employee->supervisor == 'Yes' && $leaveType->renewed_date == date('m')): ?>
                        <button 
                            class="d-inline-flex align-items-center btn btn-primary px-4 py-2 rounded-pill"
                            hx-get="<?= $adminLink . 'createPlan/' . $employee->hash_id ?>"
                            hx-target="#modals-container"
                            hx-trigger="click"
                            hx-swap="innerHTML"
                            _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                            <?= lang('Hr.createPlan') ?>
                        </button>
                    <?php else: ?>
                        <span class="text-muted"><?= lang('Hr.noYearlyLeavePlanAvailable') ?></span>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</x-admin-box>


<x-admin-box>
    <!-- Tabs -->
    <ul class="nav nav-underline mb-3" id="myTab" role="tablist">
        <li class="nav-item-active" role="presentation">
            <button class="nav-link active fw-normal" id="requests-tab"
                    data-bs-toggle="tab" data-bs-target="#requests-tab-pane"
                    type="button" role="tab" aria-controls="requests-tab-pane" aria-selected="true">
                <i data-lucide="file-text"></i> <?= lang('Hr.leaveRequests') ?>
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link fw-normal" id="balance-tab"
                    data-bs-toggle="tab" data-bs-target="#balance-tab-pane"
                    type="button" role="tab" aria-controls="balance-tab-pane" aria-selected="false">
                <i data-lucide="wallet"></i> <?= lang('Hr.myBalance') ?>
            </button>
        </li>
    </ul>

    <!-- Tab Panes -->
    <div class="tab-content" id="myTabContent">

        <!-- Balance Tab -->
        <div class="tab-pane fade" id="balance-tab-pane" role="tabpanel" aria-labelledby="balance-tab" tabindex="0">
            <div class="card-body p-4">
                <?php if (!empty($Allleavebalance)): ?>
                    <ul class="list-group list-group-flush">
                        <?php
                        for ($i = 0; $i < count($Allleavebalance); $i++):
                            $transaction      = $Allleavebalance[$i];
                            $previousBalance  = isset($Allleavebalance[$i + 1]) ? $Allleavebalance[$i + 1]->current_balance : 0;
                            $change           = $transaction->current_balance - $previousBalance;
                            $transactionData  = json_decode($transaction->data);
                            $isCredit         = $change > 0;
                            $reason           = $isCredit ? 'Added' : 'Subtracted';
                            $icon             = $isCredit ? 'bi-plus-circle-fill' : 'bi-dash-circle-fill';
                            $color            = $isCredit ? 'text-success' : 'text-warning';
                            $sign             = $isCredit ? '+' : '';
                        ?>
                            <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-3">
                                <div class="d-flex align-items-center">
                                    <i class="bi <?= $icon ?> <?= $color ?> fs-4 me-3"></i>
                                    <div>
                                        <p class="fw-bold mb-0"><?= esc($reason) ?></p>
                                        <small class="text-muted"><?= esc(date('F d, Y', strtotime($transaction->created_at))) ?></small>
                                    </div>
                                </div>
                                <span class="fw-bold fs-5 <?= $color ?>">
                                    <?= $sign . esc(number_format($change, 1)) ?>
                                </span>
                            </li>
                        <?php endfor; ?>
                    </ul>
                <?php else: ?>
                    <div class="text-center p-3">
                        <i class="fas fa-folder-open fa-3x text-muted mb-3"></i>
                        <h5 class="mt-3"><?= lang('Hr.noHistoryYet') ?></h5>
                        <p class="text-muted">When you take leave or earn new days, your transaction history will appear here.</p>
                    </div>
                    <style>.fa-3x { font-size: 4em; }</style>
                <?php endif; ?>
            </div>
        </div>


        <!-- Leave Requests Tab -->
        <div class="tab-pane fade show active" id="requests-tab-pane" role="tabpanel" aria-labelledby="requests-tab" tabindex="0">

            <!-- Search & Filter Bar -->
            <div class="pt-3 pb-3">
                <div class="position-relative">
                    <div class="d-flex justify-content-end">
                        <div class="position-relative w-100 w-sm-50 w-lg-40">
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="fas fa-search text-muted"></i></span>
                                <input type="search" id="search-filter" class="form-control border-start-0" placeholder="Search leave requests...">
                                <button id="filter-toggle-button" class="btn btn-light border" type="button" aria-label="Additional Filters">
                                    <i class="fas fa-sliders-h"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div id="filter-panel" class="d-none position-absolute top-100 end-0 w-100 w-md-75 w-lg-50 mt-2" style="z-index: 10;">
                        <div class="card shadow-lg">
                            <div class="card-body p-4">
                                <h5 class="card-title mb-3"><?= lang('Hr.filterOptions') ?></h5>
                                <div class="row g-3">
                                    <div class="col-md-12">
                                        <label for="status-filter" class="form-label"><?= lang('Hr.approvalStatus') ?></label>
                                        <select id="status-filter" class="form-select">
                                            <option value=""><?= lang('Hr.anyStatus') ?></option>
                                            <option value="draft"><?= lang('Hr.draft') ?></option>
                                            <option value="pending"><?= lang('Hr.pending') ?></option>
                                            <option value="approved"><?= lang('Hr.approved') ?></option>
                                            <option value="rejected"><?= lang('Hr.rejected') ?></option>
                                        </select>
                                    </div>
                                </div>
                                <div class="d-flex justify-content-end gap-2 pt-4">
                                    <button id="clear-filters-button" class="btn btn-light rounded-pill"><?= lang('Hr.clearFilters') ?></button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-border-1 table-hover align-middle" id="leaves-table">
                    <thead>
                        <tr>
                            <th class="px-4 py-3"><?= lang('Hr.name') ?></th>
                            <th class="px-4 py-3"><?= lang('Hr.type') ?></th>
                            <th class="px-4 py-3"><?= lang('Hr.requestedAt') ?></th>
                            <th class="px-4 py-3"><?= lang('Hr.startDate') ?></th>
                            <th class="px-4 py-3"><?= lang('Hr.endDate') ?></th>
                            <th class="px-4 py-3"><?= lang('Hr.returningDate') ?></th>
                            <th class="px-4 py-3"><?= lang('Hr.totalDaysNeeded') ?></th>
                            <th class="px-4 py-3"><?= lang('Hr.status') ?></th>
                            <th class="px-4 py-3 text-end"><?= lang('Hr.actions') ?></th>
                        </tr>
                    </thead>
                    <tbody>

                    <?php
                    /**
                     * Build one unified, deduplicated list keyed by hash_id.
                     *
                     * Own rows ($leave) are inserted first so the _is_own flag is set correctly
                     * even when GM/all_access causes the same row to appear in $requestName too.
                     */
                    $allRows = [];

                    // ── Step 1: own rows (simple getByEmployee() result, no JOINs) ──
                    foreach ($leave as $item) {
                        $hash = $item->hash_id;
                        if (isset($allRows[$hash])) continue;

                        $item->_is_own        = true;
                        $item->_display_name  = esc(ucfirst($employeeName));
                        $item->_display_phone = esc($employee->cell_phone ?? '');

                        // getByEmployee() has no JOIN so leave_type_name is absent; use the map
                        if (empty($item->leave_type_name)) {
                            $item->leave_type_name = $leaveTypeNames[$item->id] ?? 'N/A';
                        }

                        $allRows[$hash] = $item;
                    }

                    // ── Step 2: subordinate / all-access rows (JOINed, has first_name etc.) ──
                    foreach (($requestName ?? []) as $item) {
                        $hash = $item->hash_id;
                        if (isset($allRows[$hash])) continue; // own row already added above

                        $item->_is_own = ((int)($item->employee_id ?? 0) === (int)$currentEmployeeId);

                        if (!empty($item->first_name) || !empty($item->last_name)) {
                            $item->_display_name = esc(trim(($item->first_name ?? '') . ' ' . ($item->last_name ?? '')));
                        } elseif (!empty($item->employee_id)) {
                            $item->_display_name = 'Employee ID: ' . esc($item->employee_id);
                        } else {
                            $item->_display_name = 'N/A';
                        }

                        $item->_display_phone = esc($item->cell_phone ?? '');
                        $allRows[$hash] = $item;
                    }
                    ?>

                    <?php foreach ($allRows as $leaveItem): ?>
                        <?php
                        $status  = $leaveItem->status ?? 'draft';
                        $isOwn   = $leaveItem->_is_own;
                        $hashId  = esc($leaveItem->hash_id);

                        $statusBadge = match ($status) {
                            'approved' => 'bg-success',
                            'rejected' => 'bg-danger',
                            'pending'  => 'bg-warning text-dark',
                            'draft'    => 'bg-secondary',
                            default    => 'bg-light text-dark',
                        };
                        ?>
                        <tr>
                            <!-- Name -->
                            <td class="px-4 py-2">
                                <?= $leaveItem->_display_name ?>
                                <?php if (!empty($leaveItem->_display_phone)): ?>
                                    <div class="small text-muted">+251 <?= $leaveItem->_display_phone ?></div>
                                <?php endif; ?>
                            </td>

                            <!-- Leave Type -->
                            <td class="px-4 py-2"><?= esc($leaveItem->leave_type_name ?? 'N/A') ?></td>

                            <!-- Requested At -->
                            <td class="px-4 py-2">
                                <?= !empty($leaveItem->submitted_at) ? $leaveItem->submitted_at : 'N/A' ?>
                            </td>

                            <!-- Start Date -->
                            <td class="px-4 py-2">
                                <?= !empty($leaveItem->start_date) ? $leaveItem->start_date : 'N/A' ?>
                            </td>

                            <!-- End Date -->
                            <td class="px-4 py-2">
                                <?= !empty($leaveItem->end_date) ? $leaveItem->end_date : 'N/A' ?>
                            </td>

                            <!-- Return Date -->
                            <td class="px-4 py-2">
                                <?= !empty($leaveItem->return_date) ? $leaveItem->return_date : 'N/A' ?>
                            </td>

                            <!-- Days Needed -->
                            <td class="px-4 py-2"><?= esc($leaveItem->days_needed ?? 'N/A') ?></td>

                            <!-- Status Badge -->
                            <td class="px-4 py-2">
                                <span class="badge <?= $statusBadge ?> rounded-pill">
                                    <?= esc(ucfirst($status)) ?>
                                </span>
                            </td>

                            <!-- ── Actions ── -->
                            <td class="text-end px-4 py-2">
                                <div class="dropdown">
                                    <button class="btn btn-default btn-sm dropdown-toggle btn-3-dots" data-bs-toggle="dropdown"></button>
                                    <ul class="dropdown-menu dropdown-menu-end">

                                        <?php if ($isOwn): ?>
                                            <!-- 1. OWN LEAVE (the current employee's own request) -->
                                            <?php if ($status === 'draft'): ?>
                                                <li><a class="dropdown-item" style="cursor:pointer;"
                                                    hx-get="<?= $adminLink . 'showLeave/' . $hashId ?>"
                                                    hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML"
                                                    _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                    <?= lang('Hr.show') ?>
                                                </a></li>
                                                <li><hr class="dropdown-divider"></li>
                                                <li><a class="dropdown-item" style="cursor:pointer;"
                                                    hx-get="<?= $adminLink . 'editLeave/' . $hashId ?>"
                                                    hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML"
                                                    _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                    <?= lang('Hr.edit') ?>
                                                </a></li>
                                                <li><hr class="dropdown-divider"></li>
                                                <li><a class="dropdown-item" style="cursor:pointer;"
                                                    hx-get="<?= $adminLink . 'request-approvalfrom/' . $hashId ?>"
                                                    hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML"
                                                    _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                    <?= lang('Hr.request') ?>
                                                </a></li>
                                            <?php else: ?>
                                                <li><a class="dropdown-item" style="cursor:pointer;"
                                                    hx-get="<?= $adminLink . 'showLeave/' . $hashId ?>"
                                                    hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML"
                                                    _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                    <?= lang('Hr.show') ?>
                                                </a></li>
                                            <?php endif; ?>

                                        <?php elseif ($fullControlGroup): ?>
                                            <!-- 2. FULL CONTROL GROUP (superadmin, admin, ceo, hr_manager, general_manager) -->
                                            <li><a class="dropdown-item" style="cursor:pointer;"
                                                hx-get="<?= $adminLink . 'showLeave/' . $hashId ?>"
                                                hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML"
                                                _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                <?= lang('Hr.show') ?>
                                            </a></li>
                                            <?php if ($status === 'pending'): ?>
                                                <li><hr class="dropdown-divider"></li>
                                                <li><a class="dropdown-item" style="cursor:pointer;"
                                                    hx-get="<?= $adminLink . 'approvalform/' . $hashId ?>"
                                                    hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML"
                                                    _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                    <?= lang('Hr.approve') ?>
                                                </a></li>
                                                <li><hr class="dropdown-divider"></li>
                                                <li><a class="dropdown-item" style="cursor:pointer;"
                                                    hx-get="<?= $adminLink . 'backtodraftform/' . $hashId ?>"
                                                    hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML"
                                                    _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                    <?= lang('Hr.backToDraft') ?>
                                                </a></li>
                                                <li><hr class="dropdown-divider"></li>
                                                <li><a class="dropdown-item" style="cursor:pointer;"
                                                    hx-get="<?= url_to('leave-rejectedform', $hashId) ?>"
                                                    hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML"
                                                    _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                    <?= lang('Hr.reject') ?>
                                                </a></li>
                                            <?php endif; ?>

                                        <?php elseif ($hasAllAccess): ?>
                                            <!-- 3. ONLY leaves.all_access permission (not in full control group) -->
                                            <!-- Show always -->
                                            <li><a class="dropdown-item" style="cursor:pointer;"
                                                hx-get="<?= $adminLink . 'showLeave/' . $hashId ?>"
                                                hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML"
                                                _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                <?= lang('Hr.show') ?>
                                            </a></li>
                                            <!-- Action buttons only if current user is the approver -->
                                            <?php if ($status === 'pending' && isset($leaveItem->approver_id) && $leaveItem->approver_id == $currentUserId): ?>
                                                <li><hr class="dropdown-divider"></li>
                                                <li><a class="dropdown-item" style="cursor:pointer;"
                                                    hx-get="<?= $adminLink . 'approvalform/' . $hashId ?>"
                                                    hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML"
                                                    _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                    <?= lang('Hr.approve') ?>
                                                </a></li>
                                                <li><hr class="dropdown-divider"></li>
                                                <li><a class="dropdown-item" style="cursor:pointer;"
                                                    hx-get="<?= $adminLink . 'backtodraftform/' . $hashId ?>"
                                                    hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML"
                                                    _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                    <?= lang('Hr.backToDraft') ?>
                                                </a></li>
                                                <li><hr class="dropdown-divider"></li>
                                                <li><a class="dropdown-item" style="cursor:pointer;"
                                                    hx-get="<?= url_to('leave-rejectedform', $hashId) ?>"
                                                    hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML"
                                                    _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                    <?= lang('Hr.reject') ?>
                                                </a></li>
                                            <?php endif; ?>

                                        <?php else: ?>
                                            <!-- 4. Regular supervisors / department heads (they see only leaves where they are the approver) -->
                                            <li><a class="dropdown-item" style="cursor:pointer;"
                                                hx-get="<?= $adminLink . 'showLeave/' . $hashId ?>"
                                                hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML"
                                                _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                <?= lang('Hr.show') ?>
                                            </a></li>
                                            <?php if ($status === 'pending' && isset($leaveItem->approver_id) && $leaveItem->approver_id == $currentUserId): ?>
                                                <li><hr class="dropdown-divider"></li>
                                                <li><a class="dropdown-item" style="cursor:pointer;"
                                                    hx-get="<?= $adminLink . 'approvalform/' . $hashId ?>"
                                                    hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML"
                                                    _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                    <?= lang('Hr.approve') ?>
                                                </a></li>
                                                <li><hr class="dropdown-divider"></li>
                                                <li><a class="dropdown-item" style="cursor:pointer;"
                                                    hx-get="<?= url_to('leave-rejectedform', $hashId) ?>"
                                                    hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML"
                                                    _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                    <?= lang('Hr.reject') ?>
                                                </a></li>
                                            <?php endif; ?>
                                        <?php endif; ?>

                                    </ul>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                    </tbody>
                </table>
            </div>
        </div><!-- /Leave Requests Tab -->

    </div><!-- /tab-content -->
</x-admin-box>


<?php $this->endSection() ?>

<?php $this->section('scripts') ?>
<script>
    lucide.createIcons();

    $(document).ready(function() {
        const leavesTable = $('#leaves-table').DataTable({
            "searching": true,
            "dom": 'lrtip',
            "responsive": false,
            "autoWidth": false,
            "pageLength": 10,
            "columnDefs": [{
                //"orderable": false,
                "targets": 8   // Actions column
            }],
            order: [[2, 'desc']] // Default sort by Transaction Date descending
        });

        const filterToggleButton = $('#filter-toggle-button');
        const filterPanel        = $('#filter-panel');
        const clearButton        = $('#clear-filters-button');

        // Real-time global search
        $('#search-filter').on('keyup', function() {
            leavesTable.search(this.value).draw();
        });

        // Filter by status badge text (column 7)
        $('#status-filter').on('change', function() {
            leavesTable.column(7).search(this.value).draw();
        });

        // Toggle filter panel
        filterToggleButton.on('click', function(e) {
            e.stopPropagation();
            filterPanel.toggleClass('d-none');
        });

        // Clear filters
        clearButton.on('click', function() {
            $('#search-filter').val('');
            $('#status-filter').val('');
            leavesTable.search('').columns().search('').draw();
            filterPanel.addClass('d-none');
        });

        // Close panel on outside click
        $(window).on('click', function(e) {
            const insidePanel  = filterPanel.is(e.target)  || filterPanel.has(e.target).length  > 0;
            const insideToggle = filterToggleButton.is(e.target) || filterToggleButton.has(e.target).length > 0;
            if (!filterPanel.hasClass('d-none') && !insidePanel && !insideToggle) {
                filterPanel.addClass('d-none');
            }
        });
    });
</script>
<?php $this->endSection() ?>