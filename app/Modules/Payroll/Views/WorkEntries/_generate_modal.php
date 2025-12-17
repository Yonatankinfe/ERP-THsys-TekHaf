<!-- Generate Work Entries Modal -->
<div class="modal fade" id="generateModal" tabindex="-1" aria-labelledby="generateModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="<?= site_url(ADMIN_AREA . '/payroll/work-entries/generate') ?>" method="post" id="generateForm">
                <?= csrf_field() ?>
                
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title" id="generateModalLabel">
                        <i data-lucide="calendar-plus" class="me-2"></i><?= lang('WorkEntries.generateWorkEntries') ?>
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                
                <div class="modal-body px-4 py-3">
                    <div class="alert alert-info border-0 bg-info bg-opacity-10">
                        <div class="d-flex">
                            <i data-lucide="info" class="text-info me-2 flex-shrink-0" style="width: 20px; height: 20px;"></i>
                            <div>
                                <strong><?= lang('WorkEntries.generateWorkEntriesInfo') ?></strong><br>
                                <small class="text-muted">
                                    <?= lang('WorkEntries.generateWorkEntriesDescription') ?>
                                </small>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="start_date" class="form-label"><?= lang('WorkEntries.startDate') ?> <span class="text-danger">*</span></label>
                            <input type="date" 
                                   class="form-control" 
                                   id="start_date" 
                                   name="start_date" 
                                   value="<?= date('Y-m-01') ?>"
                                   required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="end_date" class="form-label"><?= lang('WorkEntries.endDate') ?> <span class="text-danger">*</span></label>
                            <input type="date" 
                                   class="form-control" 
                                   id="end_date" 
                                   name="end_date" 
                                   value="<?= date('Y-m-t') ?>"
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
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i data-lucide="x" class="me-1" style="width: 16px; height: 16px;"></i><?= lang('WorkEntries.cancel') ?>
                    </button>
                    <button type="submit" class="btn btn-primary" id="generateBtn">
                        <i data-lucide="calendar-plus" class="me-1" style="width: 16px; height: 16px;"></i>
                        <span id="generateBtnText"><?= lang('WorkEntries.generateEntries') ?></span>
                    </button>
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
        
        // Hide the modal
        const modalElement = document.getElementById('generateModal');
        const modal = bootstrap.Modal.getInstance(modalElement);
        if (modal) {
            modal.hide();
        }
    });
    
    const today = new Date();
    const currentMonth = new Date(today.getFullYear(), today.getMonth(), 1);
    const nextMonth = new Date(today.getFullYear(), today.getMonth() + 1, 0);
    
    const quickButtonsContainer = document.createElement('div');
    quickButtonsContainer.className = 'mb-3';
    quickButtonsContainer.innerHTML = `
        <label class="form-label"><?= lang('WorkEntries.quickSelection') ?></label>
        <div class="btn-group w-100" role="group">
            <button type="button" class="btn btn-outline-secondary btn-sm" onclick="setCurrentMonth()"><?= lang('WorkEntries.currentMonth') ?></button>
            <button type="button" class="btn btn-outline-secondary btn-sm" onclick="setNextMonth()"><?= lang('WorkEntries.nextMonth') ?></button>
            <button type="button" class="btn btn-outline-secondary btn-sm" onclick="setCurrentWeek()"><?= lang('WorkEntries.currentWeek') ?></button>
        </div>
    `;
    
    // Insert before the date inputs
    const dateRow = document.querySelector('.row');
    dateRow.parentNode.insertBefore(quickButtonsContainer, dateRow);
    
    // Quick selection functions
    window.setCurrentMonth = function() {
        const firstDay = new Date(today.getFullYear(), today.getMonth(), 1);
        const lastDay = new Date(today.getFullYear(), today.getMonth() + 1, 0);
        
        startDateInput.value = firstDay.toISOString().split('T')[0];
        endDateInput.value = lastDay.toISOString().split('T')[0];
        validateDates();
    };
    
    window.setNextMonth = function() {
        const firstDay = new Date(today.getFullYear(), today.getMonth() + 1, 1);
        const lastDay = new Date(today.getFullYear(), today.getMonth() + 2, 0);
        
        startDateInput.value = firstDay.toISOString().split('T')[0];
        endDateInput.value = lastDay.toISOString().split('T')[0];
        validateDates();
    };
    
    window.setCurrentWeek = function() {
        const startOfWeek = new Date(today);
        const day = startOfWeek.getDay();
        const diff = startOfWeek.getDate() - day + (day === 0 ? -6 : 1); 
        startOfWeek.setDate(diff);
        
        const endOfWeek = new Date(startOfWeek);
        endOfWeek.setDate(startOfWeek.getDate() + 6);
        
        startDateInput.value = startOfWeek.toISOString().split('T')[0];
        endDateInput.value = endOfWeek.toISOString().split('T')[0];
        validateDates();
    };
})();
</script>