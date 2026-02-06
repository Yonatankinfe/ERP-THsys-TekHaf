<div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content border-0 shadow-lg">
        <div class="modal-header border-0 pb-0">
            <h5 class="modal-title" id="createPeriodModalLabel">
                <i data-lucide="calendar-plus" class="me-2" style="width: 20px; height: 20px;"></i>
                <?= lang('PayrollPeriods.createPeriod') ?>
            </h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>

        <div class="modal-body">
            <!-- Form Card -->
            

              

                <form action="<?= $adminLink . 'store' ?>" method="post" id="periodForm">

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
                                       value="<?= old('period_name') ?>"
                                       required>
                                <div class="form-text"><?= lang('PayrollPeriods.periodNameHelp') ?></div>
                            </div>

                            <!-- Status -->
                            <div class="col-md-6 mb-3">
                                <label for="status" class="form-label"><?= lang('PayrollPeriods.status') ?> <span class="text-danger">*</span></label>
                                <select class="form-select" id="status" name="status" required>
                                    <option value="Draft" <?= old('status') === 'Draft' ? 'selected' : '' ?>><?= lang('PayrollPeriods.draft') ?></option>
                                    <option value="Processing" <?= old('status') === 'Processing' ? 'selected' : '' ?>><?= lang('PayrollPeriods.processing') ?></option>
                                    <option value="Completed" <?= old('status') === 'Completed' ? 'selected' : '' ?>><?= lang('PayrollPeriods.completed') ?></option>
                                    <option value="Locked" <?= old('status') === 'Locked' ? 'selected' : '' ?>><?= lang('PayrollPeriods.locked') ?></option>
                                </select>
                                <div class="form-text"><?= lang('PayrollPeriods.statusHelp') ?></div>
                            </div>
                        </div>

                        <div class="row">
                            <!-- Period Year -->
                            <div class="col-md-6 mb-3">
                                <label for="period_year" class="form-label"><?= lang('PayrollPeriods.year') ?> <span class="text-danger">*</span></label>
                                <select class="form-select" id="period_year" name="period_year" required onchange="updatePeriodName(); updateDateRange();">
                                    <?php 
                                    $currentYear = (int) date('Y');
                                    for ($year = $currentYear - 2; $year <= $currentYear + 5; $year++): 
                                    ?>
                                        <option value="<?= $year ?>" <?= old('period_year') == $year ? 'selected' : '' ?>>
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
                                        <option value="<?= $month ?>" <?= old('period_month') == $month ? 'selected' : '' ?>>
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
                                <input type="text" 
                                       class="form-control" 
                                       id="start_date" 
                                       name="start_date"
                                       value="<?= old('start_date') ?>"
                                       placeholder="YYYY-MM-DD"
                                       required>
                            </div>

                            <!-- End Date -->
                            <div class="col-md-6 mb-3">
                                <label for="end_date" class="form-label"><?= lang('PayrollPeriods.endDate') ?> <span class="text-danger">*</span></label>
                                <input type="text" 
                                       class="form-control" 
                                       id="end_date" 
                                       name="end_date"
                                       value="<?= old('end_date') ?>"
                                       placeholder="YYYY-MM-DD"
                                       required>
                            </div>
                        </div>

                        <!-- Branch Selection -->
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label for="branch_id" class="form-label"><?= lang('PayrollPeriods.generatePayrollFor') ?></label>
                                <select class="form-select" id="branch_id" name="branch_id">
                                    <option value="" <?= old('branch_id') === '' ? 'selected' : '' ?>><?= lang('PayrollPeriods.allBranches') ?></option>
                                    <?php if (isset($branches) && ! empty($branches)): ?>
                                        <?php foreach ($branches as $branch): ?>
                                            <option value="<?= $branch->id ?>" <?= old('branch_id') == $branch->id ? 'selected' : '' ?>>
                                                <?= esc($branch->branch_name) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                                <div class="form-text"><?= lang('PayrollPeriods.branchSelectionHelp') ?></div>
                            </div>
                        </div>

                        <div id="periodSummary" class="mt-3" style="display: none;">
                            <div class="border rounded-3 p-3 bg-light">
                                <h6 class="mb-2">Period summary</h6>
                                <div id="summaryContent" class="small text-muted"></div>
                            </div>
                        </div>

                    </div>

                    <div class="card-footer bg-light border-0 px-4 py-3">
                        <div class="d-flex justify-content-end gap-2">
                            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                                <i data-lucide="x" class="me-1" style="width: 16px; height: 16px;"></i>
                                <?= lang('PayrollPeriods.cancel') ?>
                            </button>
                            <button type="submit" class="btn btn-success">
                                <i data-lucide="check" class="me-1" style="width: 16px; height: 16px;"></i>
                                <?= lang('PayrollPeriods.createPeriod') ?>
                            </button>
                        </div>
                    </div>
                </form>
       
    </div>
</div>

<script>
const hasOldPeriodValues = <?= (old('period_year') || old('period_month') || old('start_date') || old('end_date')) ? 'true' : 'false' ?>;

let startPicker;
let endPicker;

(function initCreatePeriodModal() {
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }

    const startInput = document.getElementById('start_date');
    const endInput   = document.getElementById('end_date');
    const yearSelect = document.getElementById('period_year');
    const monthSelect = document.getElementById('period_month');

    if (! startInput || ! endInput) {
        return;
    }

    if (!hasOldPeriodValues) {
        const currentDate = new Date();
        const nextMonth = new Date(currentDate.getFullYear(), currentDate.getMonth() + 1, 1);
        yearSelect.value = nextMonth.getFullYear();
        monthSelect.value = nextMonth.getMonth() + 1;
        updatePeriodName();
        updateDateRange();
    }

    if (typeof flatpickr !== 'undefined') {
        startPicker = flatpickr(startInput, {
            dateFormat: 'Y-m-d',
            allowInput: false,
            onChange: updatePeriodSummary,
        });

        endPicker = flatpickr(endInput, {
            dateFormat: 'Y-m-d',
            allowInput: false,
            onChange: updatePeriodSummary,
        });
    } else {
        startInput.addEventListener('change', updatePeriodSummary);
        endInput.addEventListener('change', updatePeriodSummary);
    }

    updatePeriodName();
    updateDateRange();
    updatePeriodSummary();
})();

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
        
        if (startPicker && endPicker) {
            startPicker.setDate(startDateStr, false, 'Y-m-d');
            endPicker.setDate(endDateStr, false, 'Y-m-d');
        } else {
            startDateInput.value = startDateStr;
            endDateInput.value = endDateStr;
        }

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