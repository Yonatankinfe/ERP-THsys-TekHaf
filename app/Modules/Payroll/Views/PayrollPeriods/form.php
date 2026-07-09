<?php $this->extend('master') ?>

<?php $this->section('main') ?>
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-2">
                    <li class="breadcrumb-item"><a href="<?= $adminLink ?>" class="text-decoration-none"><?= lang('PayrollPeriods.payrollPeriodsTitle') ?></a></li>
                    <li class="breadcrumb-item active"><?= isset($period->id) ? lang('PayrollPeriods.editPeriod') : lang('PayrollPeriods.createPeriod') ?></li>
                </ol>
            </nav>
            <h1 class="h3 mb-1"><?= isset($period->id) ? lang('PayrollPeriods.editPeriod') : lang('PayrollPeriods.createPeriod') ?></h1>
            <p class="text-muted mb-0"><?= isset($period->id) ? lang('PayrollPeriods.editPeriodDescription') : lang('PayrollPeriods.createPeriodDescription') ?></p>
        </div>
        <div>
            <a href="<?= $adminLink ?>" class="btn btn-outline-secondary">
                <i data-lucide="arrow-left" class="me-1" style="width: 16px; height: 16px;"></i><?= lang('PayrollPeriods.back') ?>
            </a>
        </div>
    </div>

    <!-- Form Card -->
    <div class="row justify-content-center">
        <div class="col-xl-8 col-lg-10">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 px-4 py-3">
                    <div class="d-flex align-items-center">
                        <div class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                            <i data-lucide="calendar-plus" class="text-primary" style="width: 24px; height: 24px;"></i>
                        </div>
                        <div>
                            <h6 class="mb-1"><?= isset($period->id) ? lang('PayrollPeriods.editPeriodInfo') : lang('PayrollPeriods.createPeriodInfo') ?></h6>
                            <p class="text-muted small mb-0"><?= lang('PayrollPeriods.formDescription') ?></p>
                        </div>
                    </div>
                </div>

                <form action="<?= isset($period->id) ? $adminLink . 'update/' . $period->hash_id : $adminLink . 'store' ?>" method="post" id="periodForm">
                    <?= csrf_field() ?>
                    
                    <div class="card-body px-4 py-4">
                        <!-- Period Information -->
                        <div class="row">
                            <!-- Period Name -->
                            <div class="col-md-6 mb-3">
                                <label for="period_name" class="form-label"><?= lang('PayrollPeriods.periodName') ?> <span class="text-danger">*</span></label>
                                <input type="text" 
                                       class="form-control" 
                                       id="period_name" 
                                       name="period_name"
                                       placeholder="<?= lang('PayrollPeriods.periodNamePlaceholder') ?>"
                                       value="<?= old('period_name', $period->period_name ?? '') ?>"
                                       required>
                                <div class="form-text"><?= lang('PayrollPeriods.periodNameHelp') ?></div>
                            </div>

                            <!-- Status -->
                            <div class="col-md-6 mb-3">
                                <label for="status" class="form-label"><?= lang('PayrollPeriods.status') ?> <span class="text-danger">*</span></label>
                                <select class="form-select" id="status" name="status" required>
                                    <option value="Draft" <?= old('status', $period->status ?? 'Draft') === 'Draft' ? 'selected' : '' ?>><?= lang('PayrollPeriods.draft') ?></option>
                                    <option value="Processing" <?= old('status', $period->status ?? '') === 'Processing' ? 'selected' : '' ?>><?= lang('PayrollPeriods.processing') ?></option>
                                    <option value="Completed" <?= old('status', $period->status ?? '') === 'Completed' ? 'selected' : '' ?>><?= lang('PayrollPeriods.completed') ?></option>
                                    <option value="Locked" <?= old('status', $period->status ?? '') === 'Locked' ? 'selected' : '' ?>><?= lang('PayrollPeriods.locked') ?></option>
                                </select>
                                <div class="form-text"><?= lang('PayrollPeriods.statusHelp') ?></div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label for="work_entry_batch_id" class="form-label">Work entry range</label>
                                <select class="form-select" id="work_entry_batch_id" name="work_entry_batch_id" onchange="applyBatchToPeriod()">
                                    <option value="" <?= old('work_entry_batch_id', '') === '' ? 'selected' : '' ?>>Manual (use dates below)</option>
                                    <?php if (! empty($workEntryBatches ?? [])): ?>
                                        <?php foreach (($workEntryBatches ?? []) as $batch): ?>
                                            <?php
                                                $batchId = (int) ($batch->id ?? 0);
                                                $batchStart = (string) ($batch->start_date ?? '');
                                                $batchEnd = (string) ($batch->end_date ?? '');
                                                $label = $batchStart !== '' && $batchEnd !== '' ? ($batchStart . ' to ' . $batchEnd) : ('Batch #' . $batchId);
                                            ?>
                                            <option
                                                value="<?= $batchId ?>"
                                                data-start="<?= esc($batchStart) ?>"
                                                data-end="<?= esc($batchEnd) ?>"
                                                <?= (string) old('work_entry_batch_id', '') === (string) $batchId ? 'selected' : '' ?>
                                            >
                                                <?= esc($label) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <!-- Period Year -->
                            <div class="col-md-6 mb-3">
                                <label for="period_year" class="form-label"><?= lang('PayrollPeriods.year') ?> <span class="text-danger">*</span></label>
                                <select class="form-select" id="period_year" name="period_year" required onchange="updatePeriodName()">
                                    <?php 
                                    $currentYear = (int) date('Y');
                                    for ($year = $currentYear - 2; $year <= $currentYear + 5; $year++): 
                                    ?>
                                        <option value="<?= $year ?>" <?= old('period_year', $period->period_year ?? $currentYear) == $year ? 'selected' : '' ?>>
                                            <?= $year ?>
                                        </option>
                                    <?php endfor; ?>
                                </select>
                            </div>

                            <!-- Period Month -->
                            <div class="col-md-6 mb-3">
                                <label for="period_month" class="form-label"><?= lang('PayrollPeriods.month') ?> <span class="text-danger">*</span></label>
                                <select class="form-select" id="period_month" name="period_month" required onchange="updatePeriodName(); updateDateRange();">
                                    <?php for ($month = 1; $month <= 12; $month++): ?>
                                        <option value="<?= $month ?>" <?= old('period_month', $period->period_month ?? (int)date('n')) == $month ? 'selected' : '' ?>>
                                            <?= date('F', mktime(0, 0, 0, $month, 1)) ?>
                                        </option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <!-- Start Date -->
                            <div class="col-md-6 mb-3">
                                <label for="start_date" class="form-label"><?= lang('PayrollPeriods.startDate') ?> <span class="text-danger">*</span></label>
                                <input type="date" 
                                       class="form-control" 
                                       id="start_date" 
                                       name="start_date"
                                       value="<?= old('start_date', $period->start_date ? $period->start_date->format('Y-m-d') : '') ?>"
                                       required>
                            </div>

                            <!-- End Date -->
                            <div class="col-md-6 mb-3">
                                <label for="end_date" class="form-label"><?= lang('PayrollPeriods.endDate') ?> <span class="text-danger">*</span></label>
                                <input type="date" 
                                       class="form-control" 
                                       id="end_date" 
                                       name="end_date"
                                       value="<?= old('end_date', $period->end_date ? $period->end_date->format('Y-m-d') : '') ?>"
                                       required>
                            </div>
                        </div>

                        <!-- Branch Selection -->
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label for="branch_id" class="form-label"><?= lang('PayrollPeriods.generatePayrollFor') ?></label>
                                <select class="form-select" id="branch_id" name="branch_id">
                                    <option value="" <?= old('branch_id', '') === '' ? 'selected' : '' ?>><?= lang('PayrollPeriods.allBranches') ?></option>
                                    <?php if (isset($branches) && !empty($branches)): ?>
                                        <?php foreach ($branches as $branch): ?>
                                            <option value="<?= $branch->id ?>" <?= old('branch_id', '') == $branch->id ? 'selected' : '' ?>>
                                                <?= esc($branch->branch_name) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                                <div class="form-text"><?= lang('PayrollPeriods.branchSelectionHelp') ?></div>
                            </div>
                        </div>

               
                    </div>

                    <div class="card-footer">
                        <div class="d-flex justify-content-between">
                            <button type="submit" class="btn btn-primary">
                                <i data-lucide="save" class="me-1" style="width: 16px; height: 16px;"></i>
                                <?= isset($period->id) ? lang('PayrollPeriods.updatePeriod') : lang('PayrollPeriods.createPeriod') ?>
                            </button>
                            <a href="<?= $adminLink ?>" class="btn btn-secondary">
                                <i data-lucide="x" class="me-1" style="width: 16px; height: 16px;"></i><?= lang('PayrollPeriods.cancel') ?>
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>


<script>
document.addEventListener('DOMContentLoaded', function() {
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }
        updatePeriodName();
    updateDateRange();
    updatePeriodSummary();
    applyBatchToPeriod();
    
    document.getElementById('start_date').addEventListener('change', updatePeriodSummary);
    document.getElementById('end_date').addEventListener('change', updatePeriodSummary);
});

function applyBatchToPeriod() {
    const batchSelect = document.getElementById('work_entry_batch_id');
    const startDateInput = document.getElementById('start_date');
    const endDateInput = document.getElementById('end_date');
    const yearSelect = document.getElementById('period_year');
    const monthSelect = document.getElementById('period_month');

    if (!batchSelect || !startDateInput || !endDateInput || !yearSelect || !monthSelect) {
        return;
    }

    const selectedOption = batchSelect.options[batchSelect.selectedIndex];
    const start = selectedOption ? (selectedOption.getAttribute('data-start') || '') : '';
    const end = selectedOption ? (selectedOption.getAttribute('data-end') || '') : '';

    const usingBatch = batchSelect.value && start !== '' && end !== '';
    if (usingBatch) {
        startDateInput.value = start;
        endDateInput.value = end;

        const startDate = new Date(start);
        if (!isNaN(startDate.getTime())) {
            yearSelect.value = startDate.getFullYear();
            monthSelect.value = startDate.getMonth() + 1;
        }
    }

    startDateInput.readOnly = usingBatch;
    endDateInput.readOnly = usingBatch;

    updatePeriodName();
    updatePeriodSummary();
}

function updatePeriodName() {
    const yearSelect = document.getElementById('period_year');
    const monthSelect = document.getElementById('period_month');
    const nameInput = document.getElementById('period_name');
    
    if (yearSelect.value && monthSelect.value) {
        const year = yearSelect.value;
        const monthIndex = parseInt(monthSelect.value) - 1;
        const monthNames = [
            '<?= lang('PayrollPeriods.january') ?>',
            '<?= lang('PayrollPeriods.february') ?>',
            '<?= lang('PayrollPeriods.march') ?>',
            '<?= lang('PayrollPeriods.april') ?>',
            '<?= lang('PayrollPeriods.may') ?>',
            '<?= lang('PayrollPeriods.june') ?>',
            '<?= lang('PayrollPeriods.july') ?>',
            '<?= lang('PayrollPeriods.august') ?>',
            '<?= lang('PayrollPeriods.september') ?>',
            '<?= lang('PayrollPeriods.october') ?>',
            '<?= lang('PayrollPeriods.november') ?>',
            '<?= lang('PayrollPeriods.december') ?>'
        ];
        
        nameInput.value = monthNames[monthIndex] + ' ' + year;
    }
}

function updateDateRange() {
    const batchSelect = document.getElementById('work_entry_batch_id');
    if (batchSelect && batchSelect.value) {
        return;
    }

    const yearSelect = document.getElementById('period_year');
    const monthSelect = document.getElementById('period_month');
    const startDateInput = document.getElementById('start_date');
    const endDateInput = document.getElementById('end_date');
    
    if (yearSelect.value && monthSelect.value) {
        const year = parseInt(yearSelect.value);
        const month = parseInt(monthSelect.value);
        const startDate = new Date(year, month - 1, 1);
        const startDateStr = startDate.toISOString().split('T')[0];
        
        const endDate = new Date(year, month, 0);
        const endDateStr = endDate.toISOString().split('T')[0];
        
        startDateInput.value = startDateStr;
        endDateInput.value = endDateStr;
        
        updatePeriodSummary();
    }
}

function updatePeriodSummary() {
    const startDate = document.getElementById('start_date').value;
    const endDate = document.getElementById('end_date').value;
    const summaryDiv = document.getElementById('periodSummary');
    const summaryContent = document.getElementById('summaryContent');
    
    if (startDate && endDate) {
        const start = new Date(startDate);
        const end = new Date(endDate);
        
        if (start <= end) {
            const diffTime = Math.abs(end - start);
            const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24)) + 1;
            
            let workingDays = 0;
            const current = new Date(start);
            while (current <= end) {
                const dayOfWeek = current.getDay();
                if (dayOfWeek !== 0 && dayOfWeek !== 6) {
                    workingDays++;
                }
                current.setDate(current.getDate() + 1);
            }
            
            summaryContent.innerHTML = `
                <strong><?= lang('PayrollPeriods.dateRange') ?>:</strong> ${start.toLocaleDateString()} - ${end.toLocaleDateString()}<br>
                <strong><?= lang('PayrollPeriods.totalDays') ?>:</strong> ${diffDays} <?= lang('PayrollPeriods.days') ?><br>
                <strong><?= lang('PayrollPeriods.workingDays') ?>:</strong> ${workingDays} <?= lang('PayrollPeriods.days') ?><br>
                <strong><?= lang('PayrollPeriods.weekends') ?>:</strong> ${diffDays - workingDays} <?= lang('PayrollPeriods.days') ?>
            `;
            summaryDiv.style.display = 'block';
        } else {
            summaryDiv.style.display = 'none';
        }
    } else {
        summaryDiv.style.display = 'none';
    }
}

document.getElementById('periodForm').addEventListener('submit', function(e) {
    const startDate = new Date(document.getElementById('start_date').value);
    const endDate = new Date(document.getElementById('end_date').value);
    
    if (startDate > endDate) {
        e.preventDefault();
        alert('<?= lang('PayrollPeriods.endDateAfterStart') ?>');
        return false;
    }
});
</script>

<?= $this->endSection() ?>