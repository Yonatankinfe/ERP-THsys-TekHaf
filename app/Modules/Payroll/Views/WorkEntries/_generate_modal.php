<!-- Generate Work Entries Modal -->
<div id="modal-backdrop" class="modal-backdrop fade show" style="display:block;"></div>

<div id="modal" class="modal fade show" style="display:block;" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-sm">

            <form action="<?= site_url(ADMIN_AREA . '/payroll/work-entries/generate') ?>" method="post" id="generateForm">
                <?= csrf_field() ?>
                
                <div class="modal-header border-0 pb-0 px-4 pt-4 align-items-start">
                    <div>
                        <h5 class="modal-title d-flex align-items-center" id="generateModalLabel">
                            <span class="rounded-circle bg-primary bg-opacity-10 d-inline-flex align-items-center justify-content-center me-2" style="width: 32px; height: 32px;">
                                <i data-lucide="calendar-plus" class="text-primary" style="width: 18px; height: 18px;"></i>
                            </span>
                            <span><?= lang('WorkEntries.generateWorkEntries') ?></span>
                        </h5>
                    
                    </div>
                <button type="button" class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill" aria-label="Close" onclick="closeModal()"></button>
                </div>
                
                <div class="modal-body px-4 py-3">

                    <div class="row mt-2">
                        <div class="col-md-6 mb-3">
                            <label for="start_date" class="form-label"><?= lang('WorkEntries.startDate') ?> <span class="text-danger">*</span></label>
                            <input type="text" 
                                   class="form-control" 
                                   id="start_date" 
                                   name="start_date" 
                                   value="<?= isset($startDate) ? esc($startDate) : date('Y-m-01') ?>"
                                   placeholder="YYYY-MM-DD"
                                   required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="end_date" class="form-label"><?= lang('WorkEntries.endDate') ?> <span class="text-danger">*</span></label>
                            <input type="text" 
                                   class="form-control" 
                                   id="end_date" 
                                   name="end_date" 
                                   value="<?= isset($endDate) ? esc($endDate) : date('Y-m-t') ?>"
                                   placeholder="YYYY-MM-DD"
                                   required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <div class="card bg-light border-0">
                            <div class="card-body p-3">
                                <h6 class="mb-2">
                                    <i data-lucide="settings" class="me-1" style="width: 16px; height: 16px;"></i>
                                    <?= lang('WorkEntries.currentWorkSettings') ?>
                                </h6>
                                <?php if ($workSettings): ?>
                                    <div class="row text-sm">
                                        <div class="col-md-6">
                                            <div class="mb-2">
                                                <strong><?= lang('WorkEntries.workingDays') ?>:</strong><br>
                                                <span class="text-muted">
                                                    <?php if (!empty($workingDays)): ?>
                                                        <?= implode(', ', $workingDays) ?>
                                                    <?php else: ?>
                                                        Monday - Friday
                                                    <?php endif; ?>
                                                </span>
                                            </div>
                                            <?php if ($workSettings->break_start_time && $workSettings->break_end_time): ?>
                                                <div class="mb-2">
                                                    <strong><?= lang('WorkEntries.breakTime') ?>:</strong><br>
                                                    <span class="text-muted"><?= date('H:i', strtotime($workSettings->break_start_time)) ?> - <?= date('H:i', strtotime($workSettings->break_end_time)) ?></span>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-2">
                                                <strong><?= lang('WorkEntries.workHours') ?>:</strong><br>
                                                <span class="text-muted"><?= date('H:i', strtotime($workSettings->work_start_time)) ?> - <?= date('H:i', strtotime($workSettings->work_end_time)) ?></span>
                                            </div>
                                            <div class="mb-2">
                                                <strong><?= lang('WorkEntries.dailyHours') ?>:</strong><br>
                                                <span class="text-muted">
                                                    <?php
                                                    $workSettingsModel = model('App\Modules\Company\Models\CompanyWorkSettingsModel');
                                                    $dailyHours = $workSettingsModel->getWorkDurationMinutes() / 60;
                                                    echo number_format($dailyHours, 1) . ' hours';
                                                    ?>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                <?php else: ?>
                                    <div class="alert alert-warning border-0 bg-warning bg-opacity-10 mb-2">
                                        <div class="d-flex">
                                            <i data-lucide="alert-triangle" class="text-warning me-2 flex-shrink-0" style="width: 16px; height: 16px;"></i>
                                            <div>
                                                <strong><?= lang('WorkEntries.noWorkSettingsFound') ?></strong><br>
                                                <small><?= lang('WorkEntries.configureWorkSettings') ?></small>
                                            </div>
                                        </div>
                                    </div>
                                <?php endif; ?>
                                <small class="text-muted">
                                    <i data-lucide="alert-circle" class="me-1" style="width: 14px; height: 14px;"></i>
                                    <?= lang('WorkEntries.workSettingsNote') ?>
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="modal-footer border-0 pt-0">
                    <button type="submit" class="btn btn-primary rounded-pill" id="generateBtn">
                        <span id="generateBtnText"><?= lang('WorkEntries.save') ?></span>
                    </button>
                    
                                        <button type="button" class="btn btn-light rounded-pill" onclick="closeModal()"><?= lang('WorkEntries.cancel') ?></button>

                </div>
            </form>
        </div>
    </div>
</div>

<script>
(function() {
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }
    
    const form = document.getElementById('generateForm');
    const startDateInput = document.getElementById('start_date');
    const endDateInput = document.getElementById('end_date');
    const generateBtn = document.getElementById('generateBtn');
    const generateBtnText = document.getElementById('generateBtnText');

    let startPicker = null;
    let endPicker = null;

    if (typeof flatpickr !== 'undefined') {
        const today = new Date();
        const minDate = new Date(today.getFullYear(), today.getMonth(), 1);
        const maxDate = new Date(today.getFullYear(), today.getMonth() + 1, 0);

        startPicker = flatpickr(startDateInput, {
            dateFormat: 'Y-m-d',
            allowInput: true,
            defaultDate: startDateInput.value || null,
            minDate,
            maxDate,
            onChange: function(selectedDates) {
                if (selectedDates && selectedDates[0] && endPicker) {
                    endPicker.set('minDate', selectedDates[0]);
                }
                validateDates();
            },
        });

        endPicker = flatpickr(endDateInput, {
            dateFormat: 'Y-m-d',
            allowInput: true,
            defaultDate: endDateInput.value || null,
            minDate,
            maxDate,
            onChange: function(selectedDates) {
                if (selectedDates && selectedDates[0] && startPicker) {
                    startPicker.set('maxDate', selectedDates[0]);
                }
                validateDates();
            },
        });
    }
    
    function validateDates() {
        const startDate = new Date(startDateInput.value);
        const endDate = new Date(endDateInput.value);
        
        if (startDate > endDate) {
            endDateInput.setCustomValidity('<?= lang('WorkEntries.endDateAfterStart') ?>');
            return false;
        } else {
            endDateInput.setCustomValidity('');
            return true;
        }
    }
    
    startDateInput.addEventListener('change', validateDates);
    endDateInput.addEventListener('change', validateDates);

    form.addEventListener('submit', function(e) {
        if (!validateDates()) {
            e.preventDefault();
            return;
        }
        
        // Show loading overlay
        showWorkEntryGenerationLoader();
        
        closeModal();
    });
    
    const today = new Date();
    const currentMonth = new Date(today.getFullYear(), today.getMonth(), 1);
    const nextMonth = new Date(today.getFullYear(), today.getMonth() + 1, 0);

    // Quick selection functions
    window.setCurrentMonth = function() {
        const firstDay = new Date(today.getFullYear(), today.getMonth(), 1);
        const lastDay = new Date(today.getFullYear(), today.getMonth() + 1, 0);

        const firstDayStr = firstDay.toISOString().split('T')[0];
        const lastDayStr = lastDay.toISOString().split('T')[0];
        if (startPicker) {
            startPicker.setDate(firstDayStr, true);
        } else {
            startDateInput.value = firstDayStr;
        }
        if (endPicker) {
            endPicker.setDate(lastDayStr, true);
        } else {
            endDateInput.value = lastDayStr;
        }
        validateDates();
    };

    window.setNextMonth = function() {
        const firstDay = new Date(today.getFullYear(), today.getMonth() + 1, 1);
        const lastDay = new Date(today.getFullYear(), today.getMonth() + 2, 0);

        const firstDayStr = firstDay.toISOString().split('T')[0];
        const lastDayStr = lastDay.toISOString().split('T')[0];
        if (startPicker) {
            startPicker.setDate(firstDayStr, true);
        } else {
            startDateInput.value = firstDayStr;
        }
        if (endPicker) {
            endPicker.setDate(lastDayStr, true);
        } else {
            endDateInput.value = lastDayStr;
        }
        validateDates();
    };

    window.setCurrentWeek = function() {
        const startOfWeek = new Date(today);
        const day = startOfWeek.getDay();
        const diff = startOfWeek.getDate() - day + (day === 0 ? -6 : 1); 
        startOfWeek.setDate(diff);

        const endOfWeek = new Date(startOfWeek);
        endOfWeek.setDate(startOfWeek.getDate() + 6);

        const startOfWeekStr = startOfWeek.toISOString().split('T')[0];
        const endOfWeekStr = endOfWeek.toISOString().split('T')[0];
        if (startPicker) {
            startPicker.setDate(startOfWeekStr, true);
        } else {
            startDateInput.value = startOfWeekStr;
        }
        if (endPicker) {
            endPicker.setDate(endOfWeekStr, true);
        } else {
            endDateInput.value = endOfWeekStr;
        }
        validateDates();
    };
})();
</script>