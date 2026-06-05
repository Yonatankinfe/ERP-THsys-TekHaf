<?php $this->extend('master') ?>

<?php $this->section('main') ?>
<x-page-head>
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="flex-grow-1">
            <nav aria-label="breadcrumb" class="mb-3">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?= $adminLink ?>" class="text-decoration-none"><?= lang('PayrollPeriods.payrollPeriodsTitle') ?></a></li>
                    <li class="breadcrumb-item active text-muted"><?= $period->getFormattedPeriodName() ?></li>
                </ol>
            </nav>
            
            <div class="d-flex align-items-center">
                <div class="bg-<?= $period->getStatusColor() ?> bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 60px; height: 60px;">
                    <i data-lucide="calendar" class="text-<?= $period->getStatusColor() ?>" style="width: 28px; height: 28px;"></i>
                </div>
                <div>
                    <h1 class="h3 mb-1"><?= esc($period->getFormattedPeriodName()) ?></h1>
                    <p class="text-muted mb-0"><?= lang('PayrollPeriods.periodDetails') ?> - <?= $period->getDateRange() ?></p>
                </div>
            </div>
        </div>
        </x-page-head>
        <div class="d-flex gap-2">
            <!-- Status Change Actions -->
            <?php if (!empty($period->getNextAllowedStatuses())): ?>
                <div class="dropdown">
                    <button class="btn btn-outline-primary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        <i data-lucide="arrow-right" class="me-1" style="width: 16px; height: 16px;"></i>
                        <?= lang('PayrollPeriods.changeStatus') ?>
                    </button>
                    <ul class="dropdown-menu">
                        <?php foreach ($period->getNextAllowedStatuses() as $nextStatus): ?>
                            <li>
                                <a class="dropdown-item" href="#" onclick="changeStatus('<?= $nextStatus ?>')">
                                    <i data-lucide="arrow-right" class="me-2" style="width: 16px; height: 16px;"></i>
                                    <?= lang('PayrollPeriods.changeTo') ?> <?= $nextStatus ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>
            
            <?php if ($period->canEdit()): ?>
                <a
                    href="#"
                    class="btn btn-primary"
                    hx-get="<?= $adminLink ?>edit-period-modal/<?= $period->hash_id ?>"
                    hx-target="#modalContainer"
                    hx-swap="innerHTML"
                >
                    <i data-lucide="edit-2" class="me-1" style="width: 16px; height: 16px;"></i><?= lang('PayrollPeriods.edit') ?>
                </a>
            <?php endif; ?>
            
            <a href="<?= $adminLink ?>" class="btn btn-outline-secondary">
                <i data-lucide="arrow-left" class="me-1" style="width: 16px; height: 16px;"></i><?= lang('PayrollPeriods.back') ?>
            </a>
        </div>
    </div>

    <div class="row">
        <!-- Period Information -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0 px-4 py-3">
                    <h6 class="mb-0 fw-semibold">
                        <i data-lucide="info" class="me-2 text-primary" style="width: 18px; height: 18px;"></i>
                        <?= lang('PayrollPeriods.periodInformation') ?>
                    </h6>
                </div>
                <div class="card-body px-4 py-3">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-4">
                                <label class="form-label text-muted small mb-1"><?= lang('PayrollPeriods.periodName') ?></label>
                                <div class="fw-semibold"><?= esc($period->getFormattedPeriodName()) ?></div>
                            </div>
                            
                            <div class="mb-4">
                                <label class="form-label text-muted small mb-1"><?= lang('PayrollPeriods.yearMonth') ?></label>
                                <div class="fw-medium">
                                    <?= $period->getMonthName() ?> <?= $period->period_year ?>
                                    <?php if ($period->isCurrent()): ?>
                                        <span class="badge bg-info bg-opacity-10 text-info rounded-pill ms-2"><?= lang('PayrollPeriods.current') ?></span>
                                    <?php elseif ($period->isPast()): ?>
                                        <span class="badge bg-secondary bg-opacity-10 text-secondary rounded-pill ms-2"><?= lang('PayrollPeriods.past') ?></span>
                                    <?php elseif ($period->isFuture()): ?>
                                        <span class="badge bg-warning bg-opacity-10 text-warning rounded-pill ms-2"><?= lang('PayrollPeriods.future') ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>
                            
                            <div class="mb-4">
                                <label class="form-label text-muted small mb-1"><?= lang('PayrollPeriods.status') ?></label>
                                <div>
                                    <span class="badge <?= $period->getStatusBadgeClass() ?> rounded-pill">
                                        <?= esc($period->status) ?>
                                    </span>
                                </div>
                                <div class="text-muted small mt-1"><?= $period->getStatusDescription() ?></div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-4">
                                <label class="form-label text-muted small mb-1"><?= lang('PayrollPeriods.dateRange') ?></label>
                                <div class="fw-medium"><?= $period->getDateRange() ?></div>
                            </div>
                            
                            <div class="mb-4">
                                <label class="form-label text-muted small mb-1"><?= lang('PayrollPeriods.duration') ?></label>
                                <div class="fw-medium">
                                    <?= $period->getDaysInPeriod() ?> <?= lang('PayrollPeriods.totalDays') ?>
                                    <span class="text-muted">
                                        (<?= $period->getWorkingDaysInPeriod() ?> <?= lang('PayrollPeriods.workingDays') ?>)
                                    </span>
                                </div>
                            </div>
                            
                            <div class="mb-4">
                                <label class="form-label text-muted small mb-1"><?= lang('PayrollPeriods.created') ?></label>
                                <div class="fw-medium"><?= $period->getFormattedCreatedAt() ?></div>
                                <div class="text-muted small"><?= $period->getRelativeCreatedAt() ?></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Payroll Sheets Section -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 px-4 py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h6 class="mb-0 fw-semibold">
                            <i data-lucide="file-text" class="me-2 text-success" style="width: 18px; height: 18px;"></i>
                            <?= lang('PayrollPeriods.payrollSheets') ?>
                        </h6>
                        <?php if ($period->canProcess() && $payrollSheetsCount == 0): ?>
                            <button class="btn btn-success btn-sm" onclick="generatePayrollSheets()">
                                <i data-lucide="plus" class="me-1" style="width: 14px; height: 14px;"></i>
                                <?= lang('PayrollPeriods.generatePayroll') ?>
                            </button>
                        <?php elseif ($payrollSheetsCount > 0): ?>
                            <div class="btn-group" role="group">
                                <a href="<?= $adminLink ?>payroll-sheets/<?= $period->hash_id ?>" class="btn btn-primary btn-sm">
                                    <i data-lucide="eye" class="me-1" style="width: 14px; height: 14px;"></i>
                                    <?= lang('PayrollPeriods.viewPayrollSheets') ?>                                </a>
                                <button type="button" class="btn btn-primary btn-sm dropdown-toggle dropdown-toggle-split" data-bs-toggle="dropdown">
                                    <span class="visually-hidden">Toggle Dropdown</span>
                                </button>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="<?= $adminLink ?>export-payroll/<?= $period->hash_id ?>?format=excel">
                                        <i data-lucide="download" class="me-2" style="width: 16px; height: 16px;"></i><?= lang('PayrollPeriods.exportToExcel') ?>
                                    </a></li>
                                    <li><a class="dropdown-item" href="<?= $adminLink ?>export-payroll/<?= $period->hash_id ?>?format=pdf">
                                        <i data-lucide="file-text" class="me-2" style="width: 16px; height: 16px;"></i><?= lang('PayrollPeriods.exportToPdf') ?>
                                    </a></li>
                                    <?php if ($period->status === 'Draft' || $period->status === 'Processing'): ?>
                                        <li><hr class="dropdown-divider"></li>
                                        <li><a class="dropdown-item text-danger" href="#" onclick="deletePayrollSheets()">
                                            <i data-lucide="trash-2" class="me-2" style="width: 16px; height: 16px;"></i><?= lang('PayrollPeriods.deleteAllSheets') ?>
                                        </a></li>
                                    <?php endif; ?>
                                </ul>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="card-body px-4 py-3">
                    <?php if ($payrollSheetsCount > 0): ?>
                        <div class="d-flex align-items-center justify-content-between p-3 bg-light rounded">
                            <div class="d-flex align-items-center">
                                <i data-lucide="file-check" class="text-success me-3" style="width: 24px; height: 24px;"></i>
                                <div>
                                    <div class="fw-medium"><?= number_format($payrollSheetsCount) ?> <?= lang('PayrollPeriods.payrollSheetsGenerated') ?></div>
                                    <div class="text-muted small"><?= lang('PayrollPeriods.payrollSheetsReady') ?></div>
                                </div>
                            </div>
                            <!-- <a href="#" class="btn btn-outline-primary btn-sm">
                                <i data-lucide="eye" class="me-1" style="width: 14px; height: 14px;"></i>
                                <?= lang('PayrollPeriods.viewPayrollSheets') ?>
                            </a> -->
                        </div>
                    <?php else: ?>
                        <div class="text-center py-4">
                            <i data-lucide="file-x" class="mb-3 text-muted" style="width: 48px; height: 48px;"></i>
                            <h6 class="text-muted"><?= lang('PayrollPeriods.noPayrollSheets') ?></h6>
                            <p class="text-muted small mb-3"><?= lang('PayrollPeriods.noPayrollSheetsDescription') ?></p>
                            <?php if ($period->status === 'Draft' || $period->status === 'Processing'): ?>
                                <button class="btn btn-primary btn-sm" onclick="generatePayrollSheets()">
                                    <i data-lucide="plus" class="me-1" style="width: 14px; height: 14px;"></i>
                                    <?= lang('PayrollPeriods.generatePayrollSheets') ?>
                                </button>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Actions Sidebar -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0 px-4 py-3">
                    <h6 class="mb-0 fw-semibold">
                        <i data-lucide="zap" class="me-2 text-warning" style="width: 18px; height: 18px;"></i>
                        <?= lang('PayrollPeriods.quickActions') ?>
                    </h6>
                </div>
                <div class="card-body px-4 py-3">
                    <div class="d-grid gap-2">
                        <?php if ($period->canEdit()): ?>
                            <a
                                href="#"
                                class="btn btn-outline-primary btn-sm"
                                hx-get="<?= $adminLink ?>edit-period-modal/<?= $period->hash_id ?>"
                                hx-target="#modalContainer"
                                hx-swap="innerHTML"
                            >
                                <i data-lucide="edit-2" class="me-2" style="width: 16px; height: 16px;"></i>
                                <?= lang('PayrollPeriods.editPeriod') ?>
                            </a>
                        <?php endif; ?>
                        
                        <?php if ($period->canProcess()): ?>
                            <button class="btn btn-outline-warning btn-sm" onclick="changeStatus('Processing')">
                                <i data-lucide="play" class="me-2" style="width: 16px; height: 16px;"></i>
                                <?= lang('PayrollPeriods.startProcessing') ?>
                            </button>
                        <?php endif; ?>
                        
                        <?php if ($period->canComplete()): ?>
                            <button class="btn btn-outline-success btn-sm" onclick="changeStatus('Completed')">
                                <i data-lucide="check-circle" class="me-2" style="width: 16px; height: 16px;"></i>
                                <?= lang('PayrollPeriods.markCompleted') ?>
                            </button>
                        <?php endif; ?>
                        
                        <?php if ($period->canLock()): ?>
                            <button class="btn btn-outline-dark btn-sm" onclick="changeStatus('Locked')">
                                <i data-lucide="lock" class="me-2" style="width: 16px; height: 16px;"></i>
                                <?= lang('PayrollPeriods.lockPeriod') ?>
                            </button>
                        <?php endif; ?>
                        
                        <?php if ($period->canDelete()): ?>
                            <hr class="my-2">
                            <button class="btn btn-outline-danger btn-sm" onclick="deletePeriod()">
                                <i data-lucide="trash-2" class="me-2" style="width: 16px; height: 16px;"></i>
                                <?= lang('PayrollPeriods.deletePeriod') ?>
                            </button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Period Statistics -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 px-4 py-3">
                    <h6 class="mb-0 fw-semibold">
                        <i data-lucide="bar-chart-3" class="me-2 text-info" style="width: 18px; height: 18px;"></i>
                        <?= lang('PayrollPeriods.periodStatistics') ?>
                    </h6>
                </div>
                <div class="card-body px-4 py-3">
                    <div class="row text-center">
                        <div class="col-6 mb-3">
                            <div class="bg-primary bg-opacity-10 rounded p-3">
                                <i data-lucide="calendar-days" class="text-primary mb-2" style="width: 24px; height: 24px;"></i>
                                <div class="fw-bold fs-4 text-primary"><?= $period->getDaysInPeriod() ?></div>
                                <div class="text-muted small"><?= lang('PayrollPeriods.totalDays') ?></div>
                            </div>
                        </div>
                        <div class="col-6 mb-3">
                            <div class="bg-success bg-opacity-10 rounded p-3">
                                <i data-lucide="briefcase" class="text-success mb-2" style="width: 24px; height: 24px;"></i>
                                <div class="fw-bold fs-4 text-success"><?= $period->getWorkingDaysInPeriod() ?></div>
                                <div class="text-muted small"><?= lang('PayrollPeriods.workingDays') ?></div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="text-center">
                        <div class="bg-warning bg-opacity-10 rounded p-3">
                            <i data-lucide="users" class="text-warning mb-2" style="width: 24px; height: 24px;"></i>
                            <div class="fw-bold fs-4 text-warning"><?= number_format($payrollSheetsCount) ?></div>
                            <div class="text-muted small"><?= lang('PayrollPeriods.employeesProcessed') ?></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Payroll Period Modal Container -->
    <div class="modal fade" id="payrollPeriodModal" tabindex="-1" aria-hidden="true">
        <div id="modalContainer" class="h-100 d-flex align-items-center justify-content-center"></div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }
    });

    document.body.addEventListener('htmx:afterSwap', function(event) {
        if (event.detail.target && event.detail.target.id === 'modalContainer') {
            if (typeof lucide !== 'undefined') {
                lucide.createIcons();
            }

            const modal = new bootstrap.Modal(document.getElementById('payrollPeriodModal'));
            modal.show();
        }
    });

    function changeStatus(newStatus) {
        if (confirm('<?= lang('PayrollPeriods.confirmStatusChange') ?>'.replace(':status', newStatus))) {
            fetch('<?= $adminLink ?>change-status/<?= $period->hash_id ?>', {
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
            });
        }
    }

    function deletePeriod() {
        if (confirm('<?= lang('PayrollPeriods.confirmDelete') ?>')) {
            window.location.href = '<?= $adminLink ?>delete/<?= $period->hash_id ?>';
        }
    }

    function generatePayrollSheets() {
        if (confirm('<?= lang('PayrollPeriods.confirmGeneratePayrollSheets') ?>')) {
            window.location.href = '<?= $adminLink ?>generate-payroll/<?= $period->hash_id ?>';
        }
    }

    function deletePayrollSheets() {
        if (confirm('<?= lang('PayrollPeriods.confirmDeletePayrollSheets') ?>')) {
            window.location.href = '<?= $adminLink ?>delete-payroll-sheets/<?= $period->hash_id ?>';
        }
    }
    </script>

<?= $this->endSection() ?>