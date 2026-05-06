<?php $this->extend('master') ?>

<?php
    $canPayrollView = auth()->user()->can('payroll.view');
    $canPayrollCreate = auth()->user()->can('payroll.create');
    $canPayrollEdit = auth()->user()->can('payroll.edit');
    $canPayrollDelete = auth()->user()->can('payroll.delete');
?>

<?php $this->section('main') ?>
    <x-page-head>
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1"><?= lang('PayrollPeriods.payrollPeriodsTitle') ?></h1>
            <p class="text-muted mb-0"><?= lang('PayrollPeriods.managePayrollPeriods') ?></p>
        </div>
        <div class="d-flex gap-2">
            
            <!-- <button type="button" 
                    class="btn btn-outline-primary rounded-pill" 
                    hx-get="<?= $adminLink ?>generate-next-modal" 
                    hx-target="#modalContainer" 
                    hx-swap="innerHTML">
                <i data-lucide="plus-circle" class="me-2"></i><?= lang('PayrollPeriods.generateNext') ?>
            </button> -->
            <?php if ($canPayrollCreate): ?>
                <button type="button" 
                        class="btn btn-outline-primary rounded-pill" 
                        hx-get="<?= $adminLink ?>create-period-modal" 
                        hx-target="#modalContainer" 
                        hx-swap="innerHTML">
                    <i data-lucide="plus-circle" class="me-2"></i><?= lang('PayrollPeriods.createPeriod') ?>
                </button>
            <?php endif; ?>
     
        </div>
    </div>
</x-page-head>    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center">
                        <div class="bg-light rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 60px; height: 60px;">
                            <i data-lucide="calendar" class="text-primary" style="width: 24px; height: 24px;"></i>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="text-muted mb-1"><?= lang('PayrollPeriods.totalPeriods') ?></h6>
                            <h4 class="mb-0"><?= number_format($stats['total_periods']) ?></h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center">
                        <div class="bg-light rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 60px; height: 60px;">
                            <i data-lucide="edit-3" class="text-primary" style="width: 24px; height: 24px;"></i>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="text-muted mb-1"><?= lang('PayrollPeriods.draftPeriods') ?></h6>
                            <h4 class="mb-0"><?= number_format($stats['draft_periods']) ?></h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center">
                        <div class="bg-light rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 60px; height: 60px;">
                            <i data-lucide="clock" class="text-primary" style="width: 24px; height: 24px;"></i>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="text-muted mb-1"><?= lang('PayrollPeriods.processingPeriods') ?></h6>
                            <h4 class="mb-0"><?= number_format($stats['processing_periods']) ?></h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center">
                        <div class="bg-light rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 60px; height: 60px;">
                            <i data-lucide="check-circle" class="text-primary" style="width: 24px; height: 24px;"></i>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="text-muted mb-1"><?= lang('PayrollPeriods.completedPeriods') ?></h6>
                            <h4 class="mb-0"><?= number_format($stats['completed_periods']) ?></h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Search and Filter Section -->
    <div class="card border-0 shadow-sm mb-3">
      
        <div class="card-body px-3 py-2">
            <form method="get" action="<?= $adminLink ?>" id="filterForm">
                <div class="row g-2 align-items-end">
                    <!-- Search -->
                    <div class="col-md-4">
                        <label for="search" class="form-label mb-1 small text-muted"><?= lang('PayrollPeriods.searchPeriods') ?></label>
                        <div class="input-group input-group-sm">
                            <span class="input-group-text bg-light border-end-0">
                                <i data-lucide="search" style="width: 14px; height: 14px;"></i>
                            </span>
                            <input type="text" 
                                   class="form-control border-start-0 form-control-sm" 
                                   id="search" 
                                   name="search"
                                   placeholder="<?= lang('PayrollPeriods.searchPlaceholder') ?>"
                                   value="<?= esc($filters['search'] ?? '') ?>"
                                   onkeyup="debounceFilter()">
                        </div>
                    </div>

                    <!-- Year Filter -->
                    <div class="col-md-3">
                        <label for="year" class="form-label mb-1 small text-muted"><?= lang('PayrollPeriods.year') ?></label>
                        <select class="form-select form-select-sm" id="year" name="year" onchange="submitFilter()">
                            <option value=""><?= lang('PayrollPeriods.allYears') ?></option>
                            <?php foreach ($years as $year): ?>
                                <option value="<?= $year ?>" <?= ($filters['year'] == $year) ? 'selected' : '' ?>>
                                    <?= $year ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Status Filter -->
                    <div class="col-md-3">
                        <label for="status" class="form-label mb-1 small text-muted"><?= lang('PayrollPeriods.status') ?></label>
                        <select class="form-select form-select-sm" id="status" name="status" onchange="submitFilter()">
                            <option value=""><?= lang('PayrollPeriods.allStatuses') ?></option>
                            <option value="Draft" <?= ($filters['status'] == 'Draft') ? 'selected' : '' ?>><?= lang('PayrollPeriods.draft') ?></option>
                            <option value="Processing" <?= ($filters['status'] == 'Processing') ? 'selected' : '' ?>><?= lang('PayrollPeriods.processing') ?></option>
                            <option value="Completed" <?= ($filters['status'] == 'Completed') ? 'selected' : '' ?>><?= lang('PayrollPeriods.completed') ?></option>
                            <option value="Locked" <?= ($filters['status'] == 'Locked') ? 'selected' : '' ?>><?= lang('PayrollPeriods.locked') ?></option>
                        </select>
                    </div>
                     <div class="col-md-2">
   <button type="button" class="btn btn-outline-secondary btn-sm" onclick="clearFilters()">
                    <i data-lucide="x" class="me-1" style="width: 14px; height: 14px;"></i>
                    <?= lang('PayrollPeriods.clearFilters') ?>
                </button>
                </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Periods Table -->
    <div class="card border-0 shadow-sm">
        <!-- Bulk Actions Bar -->
        <div class="card-header bg-white border-0 px-4 py-3" id="bulkActionsBar" style="display: none;">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="fw-medium"><span id="selectedCount">0</span> <?= lang('PayrollPeriods.periodsSelected') ?></span>
                </div>
                <div class="d-flex gap-2">
                    <select class="form-select form-select-sm" id="bulkStatus" style="width: auto;">
                        <option value=""><?= lang('PayrollPeriods.bulkSelectStatusPlaceholder') ?></option>
                        <option value="Processing"><?= lang('PayrollPeriods.bulkMarkProcessing') ?></option>
                        <option value="Completed"><?= lang('PayrollPeriods.bulkMarkCompleted') ?></option>
                        <option value="Locked"><?= lang('PayrollPeriods.bulkMarkLocked') ?></option>
                    </select>
                    <?php if ($canPayrollEdit): ?>
                        <button type="button" class="btn btn-primary btn-sm" onclick="applyBulkAction()">
                            <i data-lucide="check" class="me-1" style="width: 14px; height: 14px;"></i>
                            <?= lang('PayrollPeriods.apply') ?>
                        </button>
                        <button type="button" class="btn btn-outline-secondary btn-sm" onclick="clearSelection()">
                            <i data-lucide="x" class="me-1" style="width: 14px; height: 14px;"></i>
                            <?= lang('PayrollPeriods.cancel') ?>
                        </button>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="card-body p-0">
            <?php if (!empty($periods)): ?>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="px-4 py-3" style="width: 40px;">
                                    <?php if ($canPayrollEdit): ?>
                                        <input type="checkbox" class="form-check-input" id="selectAll" onchange="toggleSelectAllPeriods()">
                                    <?php endif; ?>
                                </th>
                                <th class="px-4 py-3 text-muted fw-medium"><?= lang('PayrollPeriods.periodName') ?></th>
                                <th class="px-4 py-3 text-muted fw-medium"><?= lang('PayrollPeriods.dateRange') ?></th>
                                <th class="px-4 py-3 text-muted fw-medium"><?= lang('PayrollPeriods.status') ?></th>
                                <th class="px-4 py-3 text-muted fw-medium"><?= lang('PayrollPeriods.created') ?></th>
                                <th class="px-4 py-3 text-muted fw-medium text-end"><?= lang('PayrollPeriods.actions') ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($periods as $period): ?>
                                <tr>
                                    <td class="px-4 py-3">
                                        <?php if ($canPayrollEdit): ?>
                                            <input type="checkbox" class="form-check-input period-checkbox" value="<?= $period->hash_id ?>" onchange="updateBulkActions()">
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="d-flex align-items-center">
                                            <!-- <div class="bg-<?= $period->getStatusColor() ?> bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                                <i data-lucide="calendar" class="text-<?= $period->getStatusColor() ?>" style="width: 18px; height: 18px;"></i>
                                            </div> -->
                                            <div>
                                                <div class="fw-medium">
                                                    <?php if ($canPayrollView): ?>
                                                        <a href="<?= $adminLink ?>payroll-sheets/<?= $period->hash_id ?>" class="text-decoration-none">
                                                            <?= esc($period->getFormattedPeriodName()) ?>
                                                        </a>
                                                    <?php else: ?>
                                                        <?= esc($period->getFormattedPeriodName()) ?>
                                                    <?php endif; ?>
                                                </div>
                                                <div class="text-muted small">
                                                    <?= $period->getMonthName() ?> <?= $period->period_year ?>
                                                    <?php if ($period->isCurrent()): ?>
                                                        <span class="badge bg-info bg-opacity-10 text-info rounded-pill ms-1"><?= lang('PayrollPeriods.current') ?></span>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="fw-medium"><?= $period->getDateRange() ?></div>
                                        <div class="text-muted small">
                                            <?= $period->getDaysInPeriod() ?> <?= lang('PayrollPeriods.days') ?> 
                                            <!-- (<?= $period->getWorkingDaysInPeriod() ?> <?= lang('PayrollPeriods.workingDays') ?>) -->
                                        </div>
                                    </td>
                                    <td class="px-4 py-3">
                                        <span class="badge <?= $period->getStatusBadgeClass() ?> rounded-pill">
                                            <?= esc($period->status) ?>
                                        </span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="fw-medium"><?= $period->getFormattedCreatedAt() ?></div>
                                        <div class="text-muted small"><?= $period->getRelativeCreatedAt() ?></div>
                                    </td>
                                    <td class="px-4 py-3 text-end">
                                        <div class="dropdown">
                                            <button class="btn btn-outline-secondary btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                                <i data-lucide="more-horizontal" style="width: 16px; height: 16px;"></i>
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-end">
                                                <?php if ($canPayrollView): ?>
                                                    <li>
                                                        <a class="dropdown-item" href="<?= $adminLink ?>payroll-sheets/<?= $period->hash_id ?>">
                                                            <i data-lucide="eye" class="me-2" style="width: 16px; height: 16px;"></i>
                                                            <?= lang('PayrollPeriods.view') ?>
                                                        </a>
                                                    </li>
                                                    <li><hr class="dropdown-divider"></li>

                                                    <li>
                                                        <a class="dropdown-item" href="<?= site_url('payroll-sheet/' . $period->hash_id) ?>" target="_blank" rel="noopener noreferrer">
                                                            <i data-lucide="file-text" class="me-2" style="width: 16px; height: 16px;"></i>
                                                            Payroll Sheet
                                                        </a>
                                                    </li>
                                                <?php endif; ?>
                                                <?php if ($period->canEdit() && $canPayrollEdit): ?>
                                                    <li><hr class="dropdown-divider"></li>

                                                    <li>
                                                        <a class="dropdown-item"
                                                           href="#"
                                                           hx-get="<?= $adminLink ?>edit-period-modal/<?= $period->hash_id ?>"
                                                           hx-target="#modalContainer"
                                                           hx-swap="innerHTML"
                                                        >
                                                            <i data-lucide="edit-2" class="me-2" style="width: 16px; height: 16px;"></i>
                                                            <?= lang('PayrollPeriods.edit') ?>
                                                        </a>
                                                    </li>
                                                <?php endif; ?>
                                                
                                                <!-- Status Change Options -->
                                                <?php if (!empty($period->getNextAllowedStatuses()) && $canPayrollEdit): ?>
                                                    <?php foreach ($period->getNextAllowedStatuses() as $nextStatus): ?>
                                                        <li><hr class="dropdown-divider"></li>

                                                        <li>
                                                            <a class="dropdown-item"
                                                               href="#"
                                                               hx-get="<?= $adminLink ?>change-status-modal/<?= $period->hash_id ?>?status=<?= urlencode($nextStatus) ?>"
                                                               hx-target="#modalContainer"
                                                               hx-swap="innerHTML">
                                                                <i data-lucide="arrow-right" class="me-2" style="width: 16px; height: 16px;"></i>
                                                                <?= lang('PayrollPeriods.changeTo') ?> <?= $nextStatus ?>
                                                            </a>
                                                        </li>
                                                    <?php endforeach; ?>
                                                <?php endif; ?>
                                                
                                                <?php if ($canPayrollDelete): ?>
                                                    <li><hr class="dropdown-divider"></li>
                                                    <li>
                                                        <a class="dropdown-item text-danger" href="#"
                                                           hx-get="<?= $adminLink ?>delete-period-modal/<?= $period->hash_id ?>"
                                                           hx-target="#modalContainer"
                                                           hx-trigger="click"
                                                           hx-swap="innerHTML"
                                                           onclick="return false;"
                                                        >
                                                            <i data-lucide="trash-2" class="me-2" style="width: 16px; height: 16px;"></i>
                                                            <?= lang('PayrollPeriods.delete') ?>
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

            <?php else: ?>
                <div class="text-center py-5">
                    <i data-lucide="calendar-x" class="mb-3 text-muted" style="width: 64px; height: 64px;"></i>
                    <h5 class="text-muted"><?= lang('PayrollPeriods.noPeriodsFound') ?></h5>
                    <p class="text-muted mb-4"><?= lang('PayrollPeriods.noPeriodsDescription') ?></p>
                    <?php if ($canPayrollCreate): ?>
                        <button type="button"
                                class="btn btn-primary"
                                hx-get="<?= $adminLink ?>create-period-modal"
                                hx-target="#modalContainer"
                                hx-swap="innerHTML">
                            <i data-lucide="plus" class="me-2"></i><?= lang('PayrollPeriods.createFirstPeriod') ?>
                        </button>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>


<!-- Generate Next Period Modal Container -->
<div class="modal fade" id="generateNextPeriodModal" tabindex="-1" aria-labelledby="generateNextPeriodModalLabel" aria-hidden="true">
    <div id="modalContainer" class="h-100 d-flex align-items-center justify-content-center"></div>
</div>

<?= view('App\\Modules\\Payroll\\Views\\PayrollPeriods\\_payroll_generation_loader') ?>

<script>
document.addEventListener('DOMContentLoaded', function() {
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }
});

let filterTimeout;

function debounceFilter() {
    clearTimeout(filterTimeout);
    filterTimeout = setTimeout(submitFilter, 300);
}

function submitFilter() {
    const search = document.getElementById('search').value;
    const year = document.getElementById('year').value;
    const status = document.getElementById('status').value;
    
    const params = new URLSearchParams();
    if (search) params.append('search', search);
    if (year) params.append('year', year);
    if (status) params.append('status', status);
    
    const newUrl = window.location.pathname + (params.toString() ? '?' + params.toString() : '');
    window.history.pushState({}, '', newUrl);
    
    fetch(newUrl, {
        method: 'GET',
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.text())
    .then(html => {
        const parser = new DOMParser();
        const doc = parser.parseFromString(html, 'text/html');
        
        const statsCards = document.querySelectorAll('.col-xl-3 .card-body');
        const newStatsCards = doc.querySelectorAll('.col-xl-3 .card-body');
        statsCards.forEach((card, index) => {
            if (newStatsCards[index]) {
                card.innerHTML = newStatsCards[index].innerHTML;
            }
        });
        
        const tableContainer = document.querySelector('.card-body.p-0');
        const newTableContainer = doc.querySelector('.card-body.p-0');
        if (tableContainer && newTableContainer) {
            tableContainer.innerHTML = newTableContainer.innerHTML;
        }
        
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }
    })
    .catch(error => {
        console.error('Error:', error);
        window.location.href = newUrl; 
    });
}

function clearFilters() {
    document.getElementById('search').value = '';
    document.getElementById('year').value = '';
    document.getElementById('status').value = '';
    submitFilter();
}

// HTMX event listeners for modal
document.body.addEventListener('htmx:afterSwap', function(event) {
    if (event.detail.target.id === 'modalContainer') {
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }
        
        // Show the modal
        const modal = new bootstrap.Modal(document.getElementById('generateNextPeriodModal'));
        modal.show();
    }
});

function showLoadingOverlay() {
    // Hide the modal first
    const modalElement = document.getElementById('generateNextPeriodModal');
    const modal = bootstrap.Modal.getInstance(modalElement);
    if (modal) {
        modal.hide();
    }
    
    showPayrollGenerationLoader();
    
    return true;
}

function showPayrollGenerationLoader() {
    const overlay = document.getElementById('payrollGenerationLoader');
    if (!overlay) {
        return;
    }

    overlay.style.display = 'flex';

    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }
}

function changeStatus(hashId, newStatus) {
    if (confirm(`<?= lang('PayrollPeriods.confirmStatusChange') ?>`.replace(':status', newStatus))) {
        fetch('<?= $adminLink ?>change-status/' + hashId, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: 'status=' + encodeURIComponent(newStatus) + '&<?= csrf_token() ?>=' + encodeURIComponent('<?= csrf_hash() ?>')
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert(data.message || '<?= lang('PayrollPeriods.errorChangingStatus') ?>');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('<?= lang('PayrollPeriods.errorChangingStatus') ?>');
        });
    }
}

function deletePeriod(hashId) {
    if (confirm('<?= lang('PayrollPeriods.confirmDelete') ?>')) {
        fetch('<?= $adminLink ?>ajax-action', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: 'action=delete&hash_id=' + encodeURIComponent(hashId) + '&<?= csrf_token() ?>=' + encodeURIComponent('<?= csrf_hash() ?>')
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert(data.message || '<?= lang('PayrollPeriods.errorDeleting') ?>');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('<?= lang('PayrollPeriods.errorDeleting') ?>');
        });
    }
}

// Bulk Actions Functions
function toggleSelectAllPeriods() {
    const selectAll = document.getElementById('selectAll');
    if (!selectAll) {
        return;
    }
    const checkboxes = document.querySelectorAll('.period-checkbox');

    const allChecked = Array.from(checkboxes).every(cb => cb.checked);
    const newState = !allChecked;

    checkboxes.forEach(checkbox => {
        checkbox.checked = newState;
    });

    selectAll.checked = newState;

    updateBulkActions();
}

function updateBulkActions() {
    const checkboxes = document.querySelectorAll('.period-checkbox:checked');
    const count = checkboxes.length;
    const bulkActionsBar = document.getElementById('bulkActionsBar');
    const selectedCount = document.getElementById('selectedCount');
    const selectAll = document.getElementById('selectAll');
    
    if (count > 0) {
        bulkActionsBar.style.display = 'block';
        selectedCount.textContent = count;
    } else {
        bulkActionsBar.style.display = 'none';
        if (selectAll) {
            selectAll.checked = false;
        }
    }
    
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }
}

function clearSelection() {
    const selectAll = document.getElementById('selectAll');
    if (selectAll) {
        selectAll.checked = false;
    }
    document.querySelectorAll('.period-checkbox').forEach(checkbox => {
        checkbox.checked = false;
    });
    updateBulkActions();
}

function applyBulkAction() {
    const status = document.getElementById('bulkStatus').value;
    const checkboxes = document.querySelectorAll('.period-checkbox:checked');
    
    if (!status) {
        alert('Please select a status');
        return;
    }
    
    if (checkboxes.length === 0) {
        alert('Please select at least one period');
        return;
    }
    
    const periodIds = Array.from(checkboxes).map(cb => cb.value);
    
    if (confirm(`Are you sure you want to change ${periodIds.length} period(s) to ${status}?`)) {
        const formData = new URLSearchParams();
        periodIds.forEach(id => formData.append('period_ids[]', id));
        formData.append('status', status);
        formData.append('<?= csrf_token() ?>', '<?= csrf_hash() ?>');
        
        fetch('<?= $adminLink ?>bulk-change-status', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: formData.toString()
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert(data.message || 'Failed to update periods');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred while updating periods');
        });
    }
}
</script>

<?= $this->endSection() ?>