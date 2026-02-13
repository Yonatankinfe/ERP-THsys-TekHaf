<?php 
use Bonfire\Users\Models\UserModel;
$userModel = new UserModel();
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
        
        <?php if (auth()->user()->inGroup('superadmin') || auth()->user()->inGroup('admin') || auth()->user()->inGroup('ceo') || auth()->user()->inGroup('hr_manager')): ?>
            <a 
                href="<?= $adminLink . 'addLeaveBalance/' ?>"
                class="btn btn-outline-primary d-flex align-items-center gap-2"
                role="button">
                <i data-lucide="plus-circle" class="w-4 h-4"></i>
                <?= lang('Hr.addBalance') ?>
            </a>
            <a 
                href="<?= $adminLink . 'show/' ?>"
                class="btn btn-outline-primary d-flex align-items-center gap-2"
                role="button">
                <i data-lucide="eye" class="w-4 h-4"></i>
                <?= lang('Hr.overview') ?>
            </a>
            <a 
                href="<?= $adminLink . 'requestLeaveBalance' ?>"
                class="btn btn-outline-primary d-flex align-items-center gap-2"
                role="button">
                <i data-lucide="paper-plane" class="w-4 h-4"></i>
                <?= lang('Hr.renewal') ?>
            </a>
        <?php endif; ?>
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
    <!--  if ($leaveBalance && !in_array($leaveBalance->status, ['approved', 'pending', 'rejected'])): ?>
        
            $carry_forward_expiry_months = isset($leaveType->carry_forward_expiry_months) ? (int)$leaveType->carry_forward_expiry_months : 0;

            // Only proceed if we have a valid expiry period and renewal date
            if ($carry_forward_expiry_months > 0 && isset($leaveType->renewed_date)) {
                
                $shouldShowWarning = false;
                
                // Condition 1: Check if current balance exists and is greater than 0
                $hasPositiveBalance = isset($currentBalance) && is_numeric($currentBalance) && $currentBalance > 0;
                
                // Condition 2: Check if current month equals renewal month
                $currentMonth = (int)date('n'); // Current month (1-12)
                $renewalMonth = (int)$leaveType->renewed_date; // Assuming this stores month number
                $isRenewalMonth = $currentMonth === $renewalMonth;
                
                // Condition 3: Check if employee has been employed for at least carry_forward_expiry_months
                $hasBeenEmployedLongEnough = false;
                
                // Condition 4: Check if months employed divided by carry_forward_expiry_months is decimal
                $isDecimalResult = false;
                
                if ($hasPositiveBalance && $isRenewalMonth && isset($Allleavebalance) && is_array($Allleavebalance) && count($Allleavebalance) > 0) {
                    
                    // Find the earliest (oldest) balance entry for this leave type to determine employment start
                    $earliestBalanceDate = null;
                    
                    foreach ($Allleavebalance as $balance) {
                        // Only check balances for the Annual Leave type
                        if (isset($balance->leave_type_id) && $balance->leave_type_id == $leaveType->id) {
                            if (isset($balance->data)) {
                                $balanceDate = strtotime($balance->data);
                                if ($earliestBalanceDate === null || $balanceDate < $earliestBalanceDate) {
                                    $earliestBalanceDate = $balanceDate;
                                }
                            }
                        }
                    }
                    
                    // Calculate how many months the employee has been employed
                    if ($earliestBalanceDate !== null) {
                        $currentTime = time();
                        $monthsEmployed = ($currentTime - $earliestBalanceDate) / (30.44 * 24 * 60 * 60); // Average days per month
                        
                        // Check if employee has been employed for at least carry_forward_expiry_months
                        if ($monthsEmployed >= $carry_forward_expiry_months) {
                            $hasBeenEmployedLongEnough = true;
                            
                        // New condition: Check if division results in a decimal number
                            $divisionResult = $monthsEmployed / $carry_forward_expiry_months;
                            $fractional = $divisionResult - floor($divisionResult);

                            // If fractional part is 0.8 or higher, round upward (treat as whole number, no decimal)
                            $isDecimalResult = ($fractional > 0 && $fractional < 0.8);
                        }
                    }
                    
                    // Only show warning if all conditions are met
                    if ($hasBeenEmployedLongEnough && !$isDecimalResult) {
                        $shouldShowWarning = true;
                    }
                }
                
                if ($shouldShowWarning): ?>
                    <div class="alert alert-warning alert-dismissible fade show d-flex align-items-center mb-4" role="alert" id="leave-warning">
                        <div class="d-flex align-items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-triangle-alert me-2">
                                <path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3"/>
                                <path d="M12 9v4"/>
                                <path d="M12 17h.01"/>
                            </svg>
                            <div>
                                It's renewal month! You have 
                                 echo htmlspecialchars(number_format((float)$currentBalance, 1)); ?> days of unused leave balance. Request to carry forward before it expires.
                                <div>
                                    <br/>
                                    <button 
                                        class="btn btn-outline-primary btn-sm btn-outline ms-2 rounded-pill"
                                        hx-get=" $adminLink . 'requestRenewal/' . $employee->hash_id ?>"
                                        hx-target="#modals-container"
                                        hx-trigger="click"
                                        hx-swap="innerHTML"
                                        _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                         lang('Hr.requestCarryForward') ?>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
            }
            ?>
        -->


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
                <!-- Image Container -->
                <div class="d-flex align-items-center">
                    <div class="bg-success-subtle text-success rounded-circle me-4 p-3" style="min-width: 60px; min-height: 60px;">
                        <i data-lucide="calendar-range" style="width: 36px; height: 36px;"></i>
                    </div>
                    <!-- Text Container -->
                    <div>
                        <h5 class="text-dark mb-0"><?= lang('Hr.viewYearlyPlan') ?></h5>
                        <small class="text-muted"><?= lang('Hr.viewAllRequests') ?></small>
                    </div>
                </div>
                   
                <?php if($leavePlan && $leaveType->renewed_date != date('m')): ?>
                    <button 
                            class="d-inline-flex align-items-center btn btn-primary   px-4 py-2 rounded-pill"
                            hx-get="<?= $adminLink . 'showPlan/' . $employee->hash_id ?>"
                            hx-target="#modals-container"
                            hx-trigger="click"
                            hx-swap="innerHTML"
                            _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                            <?= lang('Hr.view') ?>
                        </button>
                    </a>
                <?php else: ?>
                    <?php if($employee->supervisor == 'Yes' && $leaveType->renewed_date == date('m')): ?>
                        
                        <button 
                            class="d-inline-flex align-items-center btn btn-primary   px-4 py-2 rounded-pill"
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
        

        <?php if (!empty($leaveRequest)) : ?>
            <li class="nav-item" role="presentation">
                <button class="nav-link fw-normal" id="status-tab"
                        data-bs-toggle="tab" data-bs-target="#status-tab-pane"
                        type="button" role="tab" aria-controls="status-tab-pane" aria-selected="false">
                    <i data-lucide="info"></i> <?= lang('Hr.leaveStatus') ?>
                </button>
            </li>
        <?php endif; ?>

        <li class="nav-item-active" role="presentation">
            <button class="nav-link active fw-normal" id="requests-tab"
                    data-bs-toggle="tab" data-bs-target="#requests-tab-pane"
                    type="button" role="tab" aria-controls="requests-tab-pane" aria-selected="false">
                <i data-lucide="file-text"></i> <?= lang('Hr.leaveRequests') ?>
            </button>
        </li>

        <li class="nav-item" role="presentation">
            <button class="nav-link fw-normal" id="balance-tab"
                    data-bs-toggle="tab" data-bs-target="#balance-tab-pane"
                    type="button" role="tab" aria-controls="balance-tab-pane" aria-selected="true">
                <i data-lucide="wallet"></i> <?= lang('Hr.balance') ?>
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

                    <style>
                        .fa-3x {
                            font-size: 4em; /* Makes the icon a bit larger and more prominent */
                        }
                    </style>
                <?php endif; ?>
            </div>
        </div>

         <!-- Leave Status Tab -->
        <?php if (!empty($leaveRequest)) : ?>
        <div class="tab-pane fade" id="status-tab-pane" role="tabpanel" aria-labelledby="status-tab" tabindex="0">
            <div class="col-md-12 pt-3 pb-3">
                <div class="table-responsive">
                    <table class="table table-border-1 table-hover align-middle" id="leave-status-table">
                        <thead>
                            <tr>
                                <th class="px-4 py-3"><?= lang('Hr.name') ?></th>
                                <th class="px-4 py-3"><?= lang('Hr.type') ?></th>
                                <th class="px-4 py-3"><?= lang('Hr.startDate') ?></th>
                                <th class="px-4 py-3"><?= lang('Hr.endDate') ?></th>
                                <th class="px-4 py-3"><?= lang('Hr.returningDate') ?></th>
                                <th class="px-4 py-3"><?= lang('Hr.totalDaysNeeded') ?></th>
                                <th class="px-4 py-3 text-end"><?= lang('Hr.actions') ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($requestName)): ?>
                                <?php foreach ($requestName as $leaveItem) : ?>
                                    <tr>
                                        <td class="px-4 py-2">
                                            <?php
                                                if (!empty($leaveItem->first_name) && !empty($leaveItem->last_name)) {
                                                    $fullName = esc($leaveItem->first_name . ' ' . $leaveItem->last_name);
                                                } elseif (!empty($leaveItem->first_name)) {
                                                    $fullName = esc($leaveItem->first_name);
                                                } elseif (!empty($leaveItem->last_name)) {
                                                    $fullName = esc($leaveItem->last_name);
                                                } elseif (!empty($leaveItem->employee_id)) {
                                                    $fullName = 'Employee ID: ' . esc($leaveItem->employee_id);
                                                } else {
                                                    $fullName = 'N/A';
                                                }

                                                echo $fullName;
                                            ?>
                                            <div class="small text-muted">+251 <?= esc($leaveItem->cell_phone ?? 'N/A') ?></div>
                                        </td>
                                        <td class="px-4 py-2"><?= esc($leaveItem->leave_type_name ?? 'N/A') ?></td>
                                        <td class="px-4 py-2"><?= !empty($leaveItem->start_date) ? date('M j, Y', strtotime($leaveItem->start_date)) : 'N/A' ?></td>
                                        <td class="px-4 py-2"><?= !empty($leaveItem->end_date) ? date('M j, Y', strtotime($leaveItem->end_date)) : 'N/A' ?></td>
                                        <td class="px-4 py-2"><?= !empty($leaveItem->return_date) ? date('M j, Y', strtotime($leaveItem->return_date)) : 'N/A' ?></td>
                                        <td class="px-4 py-2"><?= esc($leaveItem->days_needed ?? 'N/A') ?></td>
                                        <td class="text-end px-4 py-2">




                                            <div class="btn-group">
                                                <a class="btn btn-sm btn-light" 
                                                    hx-get="<?= $adminLink . 'showLeave/' . esc($leaveItem->hash_id) ?>"
                                                    hx-target="#modals-container"
                                                    hx-trigger="click"
                                                    hx-swap="innerHTML"
                                                    _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop"
                                                    >
                                                    <i class="fas fa-eye"></i>
                                                </a>

                                                <button type="button" class="btn btn-sm btn-light dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                                                    <i class="fas fa-ellipsis-h"></i>
                                                </button>
                                                
                                                <ul class="dropdown-menu dropdown-menu-end">
                                                    <li>
                                                        <a class="dropdown-item" style="cursor: pointer;"
                                                        hx-get="<?= $adminLink . 'approvalform/' . esc($leaveItem->hash_id) ?>"
                                                        hx-target="#modals-container"
                                                        hx-trigger="click"
                                                        hx-swap="innerHTML"
                                                        _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                            <?= lang('Hr.approve') ?>
                                                        </a>
                                                    </li>
                                                    <li><hr class="dropdown-divider"></li>
                                                    <li>
                                                        <a class="dropdown-item" style="cursor: pointer;"
                                                        hx-get="<?= $adminLink . 'backtodraftform/' . esc($leaveItem->hash_id) ?>"
                                                        hx-target="#modals-container"
                                                        hx-trigger="click"
                                                        hx-swap="innerHTML"
                                                        _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                            <?= lang('Hr.backToDraft') ?>
                                                        </a>
                                                    </li>
                                                    <li><hr class="dropdown-divider"></li>
                                                    <li>
                                                        <a class="dropdown-item" style="cursor: pointer;"
                                                            hx-get="<?= url_to("leave-rejectedform", esc($leaveItem->hash_id)) ?>"
                                                            hx-target="#modals-container"
                                                            hx-trigger="click"
                                                            hx-swap="innerHTML"
                                                            _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop"
                                                            >
                                                            <?= lang('Hr.reject') ?>
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- Leave Requests Tab -->
        <div class="tab-pane fade show active" id="requests-tab-pane" role="tabpanel" aria-labelledby="requests-tab" tabindex="0">
            <div class="col-md-16 pt-3 pb-3">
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
                                            <option value="pending"><?= lang('Hr.pending') ?></option>
                                            <option value="approved"><?= lang('Hr.approved') ?></option>
                                            <option value="rejected"><?= lang('Hr.rejected') ?></option>
                                        </select>
                                    </div>
                                </div>
                                <div class="d-flex justify-content-end gap-2 pt-4">
                                    <button id="clear-filters-button" class="btn btn-light"><?= lang('Hr.clearFilters') ?></button>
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
                        <th class="px-4 py-3"><?= lang('Hr.status') ?></th>
                        <th class="px-4 py-3 text-end"><?= lang('Hr.actions') ?></th>
                    </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($leave as $leaveItem) : ?>
                            <tr>
                                <td class="px-4 py-2"><?= esc(ucfirst($employeeName)) ?>
                                    <div class="small text-muted">+251 <?=  $employee->cell_phone ?></div> 
                                </td>
                                
                                <td class="px-4 py-2"><?= esc($leaveTypeNames[$leaveItem->id]) ?></td>
                                <td class="px-4 py-2"><?= !empty($leaveItem->submitted_at) ? date('M j, Y', strtotime($leaveItem->submitted_at)) : 'N/A' ?></td>
                                <td class="px-4 py-2"><?= !empty($leaveItem->start_date) ? date('M j, Y', strtotime($leaveItem->start_date)) : 'N/A' ?></td>
                                <td class="px-4 py-2"><?= !empty($leaveItem->end_date) ? date('M j, Y', strtotime($leaveItem->end_date)) : 'N/A' ?></td>
                                <td class="px-4 py-2"><?= !empty($leaveItem->return_date) ? date('M j, Y', strtotime($leaveItem->return_date)) : 'N/A' ?></td>

                                <td class="px-4 py-2">
                                    <?php
                                    $statusBadge = match ($leaveItem->status) {
                                        'approved' => 'bg-success-subtle text-success-emphasis',
                                        'rejected' => 'bg-danger-subtle text-danger-emphasis',
                                        'pending'  => 'bg-warning-subtle text-warning-emphasis',
                                        'draft'    => 'bg-secondary-subtle text-secondary-emphasis',
                                        default    => 'bg-light text-dark',
                                    };
                                    ?>
                                    <span class="badge <?= $statusBadge ?> rounded-pill">
                                        <?= esc(ucfirst($leaveItem->status ?? 'Pending')) ?>
                                    </span>
                                </td>
                                
                                <td class="text-end px-4 py-2">

                                  
                                    <div class="btn-group">
                                        <button type="button" class="btn btn-sm btn-light dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                                            <i class="fas fa-ellipsis-h"></i>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end">
                                            <?php if ($leaveItem->status === 'draft'): ?>
                                                <li>
                                                    <a class="dropdown-item" style="cursor: pointer;" 
                                                        hx-get="<?= $adminLink . 'showLeave/' . esc($leaveItem->hash_id) ?>"
                                                        hx-target="#modals-container"
                                                        hx-trigger="click"
                                                        hx-swap="innerHTML"
                                                        _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop"
                                                        >
                                                        <?= lang('Hr.show') ?>
                                                    </a>
                                                </li>
                                                <li><hr class="dropdown-divider"></li>
                                                <li>
                                                    <a class="dropdown-item"  style="cursor: pointer;"
                                                        hx-get="<?= $adminLink . 'editLeave/' . esc($leaveItem->hash_id) ?>"
                                                        hx-target="#modals-container"
                                                        hx-trigger="click"
                                                        hx-swap="innerHTML"
                                                        _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop"
                                                        >
                                                        <?= lang('Hr.edit') ?>
                                                    </a>
                                                </li>
                                                <li><hr class="dropdown-divider"></li>
                                                <li>
                                                    <a class="dropdown-item" style="cursor: pointer;"
                                                        hx-get="<?= $adminLink . 'request-approvalfrom/' . esc($leaveItem->hash_id) ?>"
                                                        hx-target="#modals-container"
                                                        hx-trigger="click"
                                                        hx-swap="innerHTML"
                                                         _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">    
                                                    <?= lang('Hr.request') ?>
                                                    </a>
                                                </li>
                                  

                                            <?php elseif ($leaveItem->status === 'rejected' || $leaveItem->status === 'pending' || $leaveItem->status === 'approved'): ?>
                                                
                                                <li>
                                                   <a class="dropdown-item " style="cursor: pointer;"
                                                        hx-get="<?= $adminLink . 'showLeave/' . esc($leaveItem->hash_id) ?>"
                                                        hx-target="#modals-container"
                                                        hx-trigger="click"
                                                        hx-swap="innerHTML"
                                                        _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop"
                                                        >
                                                        <?= lang('Hr.show') ?>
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
    </div> <!-- /tab-content -->
</x-admin-box>


<?php $this->endSection() ?>

<?php $this->section('scripts') ?>
<script>
    // Activate Lucide Icons
    lucide.createIcons();

    $(document).ready(function() {
        // Initialize DataTable
        const leavesTable = $('#leaves-table').DataTable({
            "searching": true,
            "dom": 'lrtip', // Hides default search box
            "responsive": true,
            "autoWidth": false,
            "pageLength": 10,
            "columnDefs": [{
                "orderable": false, // Disable sorting on Actions column
                "targets": 6
            }]
        });

        const statusTable = $('#leave-status-table').DataTable({
            "searching": true,
            "dom": 'lrtip',
            "responsive": true,
            "autoWidth": false,
            "pageLength": 10,
            "language": {
                "emptyTable": "No data available in table"
            },
            "columnDefs": [{
                "orderable": false, // Disable sorting on Actions column
                "targets": 6
            }]
        });

        // Get DOM elements
        const filterToggleButton = $('#filter-toggle-button');
        const filterPanel = $('#filter-panel');
        const clearButton = $('#clear-filters-button');

        // Real-time search
        $('#search-filter').on('keyup', function() {
            leavesTable.search(this.value).draw();
        });

        // Custom filter logic
        $('#status-filter').on('change', function() {
            leavesTable.column(6).search(this.value).draw();// modify it later
        });

        $('#category-filter').on('change', function() {
            leavesTable.column(6).search(this.value).draw();
        });

        // Toggle filter panel
        filterToggleButton.on('click', function(event) {
            event.stopPropagation();
            filterPanel.toggleClass('d-none');
        });

        // Clear all filters
        clearButton.on('click', function() {
            $('#search-filter').val('');
            $('#status-filter').val('');
            $('#category-filter').val('');
            leavesTable.search('').columns().search('').draw();
            filterPanel.toggleClass('d-none');
        });

        // Close filter panel when clicking outside
        $(window).on('click', function(event) {
            const isClickInsidePanel = filterPanel.is(event.target) || filterPanel.has(event.target).length > 0;
            const isClickOnToggleButton = filterToggleButton.is(event.target) || filterToggleButton.has(event.target).length > 0;
            if (!filterPanel.hasClass('d-none') && !isClickInsidePanel && !isClickOnToggleButton) {
                filterPanel.toggleClass('d-none');
            }
        });
    });
</script>
<?php $this->endSection() ?>