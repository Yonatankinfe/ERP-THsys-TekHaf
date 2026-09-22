<?= $this->extend('master') ?>

<?= $this->section('main') ?>


<x-page-head>
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center ">
        <div>
            <h1 class="h3 mb-1"><?= lang('WorkEntries.workEntriesTitle') ?></h1>
            <p class="text-muted mb-0"><?= lang('WorkEntries.manageWorkEntries') ?></p>
        </div>
        <div class="d-flex gap-2">
            <?php if (auth()->user()->can('workentries.create')): ?>
                <?php /* <button type="button" class="btn btn-outline-primary rounded-pill" onclick="loadGenerateModal()">
                    <i data-lucide="plus" class="me-2"></i><?= lang('WorkEntries.generateWorkEntries') ?>
                </button> */ ?>
                <?php if (($stats['employees_with_entries'] ?? 0) > ($stats['employees_approved_or_onhold'] ?? 0)): ?>
                    <button type="button" class="btn btn-outline-primary rounded-pill btn-sm" onclick="loadRegenerateModal()">
                        <i data-lucide="refresh-ccw" class="me-2"></i>Regenerate
                    </button>
                <?php endif; ?>
                <?php /* <button type="button" class="btn btn-outline-primary rounded-pill" onclick="loadImportModal()">
                    <i data-lucide="upload" class="me-1" style="width: 16px; height: 16px;"></i>
                    <?= lang('WorkEntries.importAttendance') ?>
                </button> */ ?>
            <?php endif; ?>
            <?php if (auth()->user()->can('workentries.approve')): ?>
                <?php if (($stats['employees_with_entries'] ?? 0) > ($stats['employees_approved_or_onhold'] ?? 0)): ?>
                    <button type="button" class="btn btn-outline-primary rounded-pill btn-sm" onclick="loadMassApproveModal()">
                        <i data-lucide="check-check" class="me-1" style="width: 16px; height: 16px;"></i>
                        Mass approve
                    </button>
                <?php endif; ?>
                <?php if (($stats['employees_approved_or_onhold'] ?? 0) > 0 && ($stats['employees_with_entries'] ?? 0) == ($stats['employees_approved_or_onhold'] ?? 0)): ?>
                    <button type="button" class="btn btn-outline-danger rounded-pill btn-sm" onclick="loadMassUnapproveModal()">
                        <i data-lucide="rotate-ccw" class="me-1" style="width: 16px; height: 16px;"></i>
                        Mass unapprove
                    </button>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
</x-page-head>

    <!-- Statistics Cards -->
    <div class="row row-cols-2 row-cols-md-4 row-cols-lg-4 g-2 mb-3">
        <div class="col">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body px-4 py-3">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-primary bg-opacity-10 p-3 rounded">
                                <i data-lucide="calendar" class="text-primary" style="width: 22px; height: 22px;"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-2">
                            <div class="text-muted"><?= lang('WorkEntries.employeesWithWorkEntries') ?></div>
                            <div class="fw-semibold" style="font-size: 1.35rem;" id="stat-employees-with-entries"><?= number_format($stats['employees_with_entries'] ?? 0) ?></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body px-4 py-3">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-info bg-opacity-10 p-3 rounded">
                                <i data-lucide="clock" class="text-info" style="width: 22px; height: 22px;"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-2">
                            <div class="text-muted"><?= lang('WorkEntries.employeesApproved') ?></div>
                            <div class="fw-semibold" style="font-size: 1.35rem;" id="stat-employees-approved"><?= number_format($stats['employees_approved'] ?? 0) ?></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body px-4 py-3">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-warning bg-opacity-10 p-3 rounded">
                                <i data-lucide="clock-3" class="text-warning" style="width: 22px; height: 22px;"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-2">
                            <div class="text-muted"><?= lang('WorkEntries.employeesWithOvertime') ?></div>
                            <div class="fw-semibold" style="font-size: 1.35rem;" id="stat-employees-with-overtime"><?= number_format($stats['employees_with_overtime'] ?? 0) ?></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body px-4 py-3">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-secondary bg-opacity-10 p-3 rounded">
                                <i data-lucide="pause-circle" class="text-secondary" style="width: 22px; height: 22px;"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-2">
                            <div class="text-muted"><?= lang('WorkEntries.employeesOnhold') ?></div>
                            <div class="fw-semibold" style="font-size: 1.35rem;" id="stat-employees-onhold"><?= number_format($stats['employees_onhold'] ?? 0) ?></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Skipped Employees Alert -->
    <div id="skippedEmployeesAlert" class="alert alert-danger d-flex align-items-center mb-3" style="display: none !important;">
        <i data-lucide="alert-triangle" class="me-2" style="width: 20px; height: 20px;"></i>
        <div class="flex-grow-1">
            <strong>Action Required:</strong> <span id="skippedEmployeesText"></span> issues found during work entry generation that need to be resolved.
        </div>
        <button type="button" class="btn btn-sm btn-danger rounded-pill px-3" onclick="loadSkippedModal()">
            See Details
        </button>
    </div>

       <!-- Calendar Navigation -->
       <div class="card border-0 shadow-sm">
       <div class="card-header bg-white border-0 px-4 py-3">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div class="d-flex align-items-center gap-3">
            <h5 class="mb-0"><?= lang('WorkEntries.workEntriesCalendar') ?></h5>
            <div class="d-flex align-items-center gap-2">
                <select id="calendarMonth" name="month" class="form-select form-select-sm" style="width: 120px;" onchange="loadCalendarData()">
                    <option value="1" <?= $currentMonth == 1 ? 'selected' : '' ?>><?= lang('WorkEntries.january') ?></option>
                    <option value="2" <?= $currentMonth == 2 ? 'selected' : '' ?>><?= lang('WorkEntries.february') ?></option>
                    <option value="3" <?= $currentMonth == 3 ? 'selected' : '' ?>><?= lang('WorkEntries.march') ?></option>
                    <option value="4" <?= $currentMonth == 4 ? 'selected' : '' ?>><?= lang('WorkEntries.april') ?></option>
                    <option value="5" <?= $currentMonth == 5 ? 'selected' : '' ?>><?= lang('WorkEntries.may') ?></option>
                    <option value="6" <?= $currentMonth == 6 ? 'selected' : '' ?>><?= lang('WorkEntries.june') ?></option>
                    <option value="7" <?= $currentMonth == 7 ? 'selected' : '' ?>><?= lang('WorkEntries.july') ?></option>
                    <option value="8" <?= $currentMonth == 8 ? 'selected' : '' ?>><?= lang('WorkEntries.august') ?></option>
                    <option value="9" <?= $currentMonth == 9 ? 'selected' : '' ?>><?= lang('WorkEntries.september') ?></option>
                    <option value="10" <?= $currentMonth == 10 ? 'selected' : '' ?>><?= lang('WorkEntries.october') ?></option>
                    <option value="11" <?= $currentMonth == 11 ? 'selected' : '' ?>><?= lang('WorkEntries.november') ?></option>
                    <option value="12" <?= $currentMonth == 12 ? 'selected' : '' ?>><?= lang('WorkEntries.december') ?></option>
                </select>
                <select id="calendarYear" name="year" class="form-select form-select-sm" style="width: 90px;" onchange="loadCalendarData()">
                    <?php 
                    $startYear = 2020;
                    $endYear = date('Y') + 2;
                    for ($year = $endYear; $year >= $startYear; $year--): 
                    ?>
                        <option value="<?= $year ?>" <?= $currentYear == $year ? 'selected' : '' ?>><?= $year ?></option>
                    <?php endfor; ?>
                </select>
            </div>
        </div>
        <div class="d-flex gap-2">
            <button type="button" class="btn btn-outline-secondary btn-sm" onclick="goToPreviousMonth()">
                <i data-lucide="chevron-left" style="width: 16px; height: 16px;"></i>
            </button>
            <button type="button" class="btn btn-outline-secondary btn-sm" onclick="goToNextMonth()">
                <i data-lucide="chevron-right" style="width: 16px; height: 16px;"></i>
            </button>
            <button type="button" class="btn btn-outline-primary btn-sm" onclick="goToCurrentMonthAjax()">
                <i data-lucide="calendar-days" class="me-1" style="width: 14px; height: 14px;"></i>
                <?= lang('WorkEntries.today') ?>
            </button>
        </div>
    </div>

    <!-- Bottom Row - Search and Filters -->
    <div class="row g-3 align-items-end">
        <div class="col-md-4">
            <label for="employeeSearch" class="form-label small text-muted mb-1"><?= lang('WorkEntries.searchEmployee') ?></label>
            <div class="input-group input-group-sm">
                <span class="input-group-text bg-light border-end-0">
                    <i data-lucide="user" style="width: 14px; height: 14px;" class="text-muted"></i>
                </span>
                <input type="text" 
                       class="form-control border-start-0" 
                       id="employeeSearch" 
                       placeholder="<?= lang('WorkEntries.nameOrEmployeeCode') ?>"
                       onkeyup="filterCalendar()">
            </div>
        </div>

        <!-- Department Filter -->
        <?php if (auth()->user()->can('workentries.all_access')): ?>
            <div class="col-md-3">
                <label for="departmentFilter" class="form-label small text-muted mb-1"><?= lang('WorkEntries.department') ?></label>
                <select class="form-select form-select-sm" id="departmentFilter" onchange="filterCalendar()">
                    <option value=""><?= lang('WorkEntries.allDepartments') ?></option>
                </select>
            </div>
        <?php endif; ?>

        <!-- Attendance Filter -->
        <div class="col-md-3">
            <label for="attendanceFilter" class="form-label small text-muted mb-1"><?= lang('WorkEntries.attendanceStatus') ?></label>
            <select class="form-select form-select-sm" id="attendanceFilter" onchange="filterCalendar()">
                <option value=""><?= lang('WorkEntries.allStatus') ?></option>
                <option value="present"><?= lang('WorkEntries.present') ?></option>
                <option value="absent"><?= lang('WorkEntries.absent') ?></option>
                <option value="illegal_absent">Illegal Absent</option>
                <option value="legal_absent">Legal Absent</option>
                <option value="late"><?= lang('WorkEntries.late') ?></option>
                <option value="early"><?= lang('WorkEntries.early') ?></option>
                <option value="overtime"><?= lang('WorkEntries.overtime') ?></option>
                <option value="onhold"><?= lang('WorkEntries.onhold') ?></option>
                 <option value="unhired">Unhired/Terminated</option>

            </select>
        </div>

        <!-- Clear Filters Button -->
        <div class="col-md-1">
            <button type="button" class="btn btn-outline-secondary btn-sm w-100" onclick="clearFilters()">
                <i data-lucide="rotate-ccw" class="me-1" style="width: 14px; height: 14px;"></i>
                <?= lang('WorkEntries.clear') ?>
            </button>
        </div>
    </div>
</div>
        <div class="card-body p-0" id="calendar-container">
        </div>
    </div>

    <!-- Legend -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body px-4 py-3">
                    <h6 class="mb-3"><?= lang('WorkEntries.legend') ?></h6>
                    <div class="row">
                        <div class="col-md-3 mb-2">
                            <div class="d-flex align-items-center">
                                <div class="bg-success rounded me-2" style="width: 20px; height: 12px;"></div>
                                <small><?= lang('WorkEntries.present') ?></small>
                            </div>
                        </div>
                        <div class="col-md-3 mb-2">
                            <div class="d-flex align-items-center">
                                <div class="bg-info rounded me-2" style="width: 20px; height: 12px;"></div>
                                <small><?= lang('WorkEntries.clockedIn') ?></small>
                            </div>
                        </div>
                        <div class="col-md-3 mb-2">
                            <div class="d-flex align-items-center">
                                <div class="bg-danger rounded me-2" style="width: 20px; height: 12px;"></div>
                                <small>Illegal Absent</small>
                            </div>
                        </div>
                        <div class="col-md-3 mb-2">
                            <div class="d-flex align-items-center">
                                <div class="bg-warning rounded me-2" style="width: 20px; height: 12px;"></div>
                                <small>Legal Absent</small>
                            </div>
                        </div>
                        <div class="col-md-3 mb-2">
                            <div class="d-flex align-items-center">
                                <span class="badge bg-warning rounded-pill me-2" style="font-size: 0.6rem;">OT</span>
                                <small><?= lang('WorkEntries.overtime') ?></small>
                            </div>
                        </div>
                        <div class="col-md-3 mb-2">
                            <div class="d-flex align-items-center">
                                <div class="bg-light border rounded me-2" style="width: 20px; height: 12px; display: flex; align-items: center; justify-content: center;">
                                    <span class="text-muted" style="font-size: 0.6rem; font-weight: 600;">W</span>
                                </div>
                                <small><?= lang('WorkEntries.weekend') ?> (Clickable)</small>
                            </div>
                        </div>
                        <div class="col-md-3 mb-2">
                            <div class="d-flex align-items-center">
                                <div class="bg-light border rounded me-2" style="width: 20px; height: 12px; display: flex; align-items: center; justify-content: center;">
                                    <span class="text-muted" style="font-size: 0.6rem; font-weight: 600;">H</span>
                                </div>
                                <small><?= lang('WorkEntries.holiday') ?> (Clickable)</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div id="modals-container"></div>

<style>
    #workEntryGenerationLoader {
        position: fixed;
        inset: 0;
        display: none;
        align-items: center;
        justify-content: center;
        background: rgba(0, 0, 0, 0.8);
        z-index: 1060;
        backdrop-filter: blur(5px);
    }

    #workEntryGenerationLoader .loader-card {
        background: #ffffff;
        border-radius: 16px;
        padding: 40px 60px;
        text-align: center;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        max-width: 500px;
        animation: fadeInScale 0.3s ease-out;
    }

    @keyframes fadeInScale {
        from {
            opacity: 0;
            transform: scale(0.9);
        }
        to {
            opacity: 1;
            transform: scale(1);
        }
    }
</style>

<div id="workEntryGenerationLoader" aria-live="polite" aria-busy="true">
    <div class="loader-card">
        <div class="mb-3">
            <div class="spinner-border text-success" role="status" style="width: 4rem; height: 4rem; border-width: 0.3rem;">
                <span class="visually-hidden"><?= lang('WorkEntries.generating') ?></span>
            </div>
        </div>
        <h4 class="mb-2" style="color: #2c3e50; font-weight: 600;"><?= lang('WorkEntries.generateWorkEntries') ?></h4>
        <p class="mb-3" style="color: #6c757d; font-size: 15px;"><?= lang('WorkEntries.generating') ?></p>
        <div class="bg-light rounded-3 p-3 mb-3">
            <div class="d-flex align-items-center justify-content-center gap-2" style="color: #495057; font-size: 14px;">
                <div class="spinner-grow spinner-grow-sm text-success" role="status"></div>
                <span><?= lang('WorkEntries.generateWorkEntriesDescription') ?></span>
            </div>
        </div>
    </div>
</div>

<script>
function loadGenerateModal() {
    const month = document.getElementById('calendarMonth').value;
    const year  = document.getElementById('calendarYear').value;

    fetch('<?= $adminLink ?>generate-modal?year=' + year + '&month=' + month)
        .then(response => response.text())
        .then(html => {
            const container = document.getElementById('modals-container');

            document.querySelectorAll('#modal, #modal-backdrop').forEach(function (el) {
                el.remove();
            });

            container.innerHTML = html;

            const scripts = container.querySelectorAll('script');
            scripts.forEach(script => {
                if (script.src) {
                    script.remove();
                    return;
                }

                if (script.textContent && script.textContent.indexOf('function newXHR') !== -1) {
                    script.remove();
                    return;
                }

                const newScript = document.createElement('script');
                newScript.textContent = script.textContent;
                document.body.appendChild(newScript);
                script.remove();
            });

            if (typeof lucide !== 'undefined') {
                lucide.createIcons();
            }

            const modal = document.getElementById('modal');
            const backdrop = document.getElementById('modal-backdrop');
            if (modal) {
                modal.classList.add('show');
            }
            if (backdrop) {
                backdrop.classList.add('show');
            }
        })
        .catch(error => {
            console.error('Error loading modal:', error);
            showToast('Error loading modal', 'error');
        });
}

function loadRegenerateModal() {
    const month = document.getElementById('calendarMonth').value;
    const year  = document.getElementById('calendarYear').value;

    fetch('<?= $adminLink ?>regenerate-modal?year=' + year + '&month=' + month)
        .then(response => response.text())
        .then(html => {
            const container = document.getElementById('modals-container');

            document.querySelectorAll('#modal, #modal-backdrop').forEach(function (el) {
                el.remove();
            });

            container.innerHTML = html;

            const scripts = container.querySelectorAll('script');
            scripts.forEach(script => {
                if (script.src) {
                    script.remove();
                    return;
                }

                if (script.textContent && script.textContent.indexOf('function newXHR') !== -1) {
                    script.remove();
                    return;
                }

                const newScript = document.createElement('script');
                newScript.textContent = script.textContent;
                document.body.appendChild(newScript);
                script.remove();
            });

            if (typeof lucide !== 'undefined') {
                lucide.createIcons();
            }

            const modal = document.getElementById('modal');
            const backdrop = document.getElementById('modal-backdrop');
            if (modal) {
                modal.classList.add('show');
            }
            if (backdrop) {
                backdrop.classList.add('show');
            }
        })
        .catch(error => {
            console.error('Error loading modal:', error);
            showToast('Error loading modal', 'error');
        });
}

function loadMassApproveModal() {
    const month = document.getElementById('calendarMonth').value;
    const year  = document.getElementById('calendarYear').value;

    fetch('<?= $adminLink ?>mass-approve-modal?year=' + year + '&month=' + month)
        .then(response => response.text())
        .then(html => {
            const container = document.getElementById('modals-container');

            document.querySelectorAll('#modal, #modal-backdrop').forEach(function (el) {
                el.remove();
            });

            container.innerHTML = html;

            const scripts = container.querySelectorAll('script');
            scripts.forEach(script => {
                if (script.src) {
                    script.remove();
                    return;
                }

                if (script.textContent && script.textContent.indexOf('function newXHR') !== -1) {
                    script.remove();
                    return;
                }

                const newScript = document.createElement('script');
                newScript.textContent = script.textContent;
                document.body.appendChild(newScript);
                script.remove();
            });

            if (typeof lucide !== 'undefined') {
                lucide.createIcons();
            }

            const modal = document.getElementById('modal');
            const backdrop = document.getElementById('modal-backdrop');
            if (modal) {
                modal.classList.add('show');
            }
            if (backdrop) {
                backdrop.classList.add('show');
            }
        })
        .catch(error => {
            console.error('Error loading modal:', error);
            showToast('Error loading modal', 'error');
        });
}
function loadMassUnapproveModal() {
    const month = document.getElementById('calendarMonth').value;
    const year  = document.getElementById('calendarYear').value;

    fetch('<?= $adminLink ?>mass-unapprove-modal?year=' + year + '&month=' + month)
        .then(response => response.text())
        .then(html => {
            const container = document.getElementById('modals-container');

            document.querySelectorAll('#modal, #modal-backdrop').forEach(function (el) {
                el.remove();
            });

            container.innerHTML = html;

            const scripts = container.querySelectorAll('script');
            scripts.forEach(script => {
                if (script.src) {
                    script.remove();
                    return;
                }
                const newScript = document.createElement('script');
                newScript.textContent = script.textContent;
                document.body.appendChild(newScript);
                script.remove();
            });

            if (typeof lucide !== 'undefined') {
                lucide.createIcons();
            }

            const modal = document.getElementById('modal');
            const backdrop = document.getElementById('modal-backdrop');
            if (modal) modal.classList.add('show');
            if (backdrop) backdrop.classList.add('show');
        })
        .catch(error => {
            console.error('Error loading modal:', error);
            showToast('Error loading modal', 'error');
        });
}
function loadEmployeeApproveModal(employeeId) {
    const month = document.getElementById('calendarMonth').value;
    const year  = document.getElementById('calendarYear').value;

    fetch('<?= $adminLink ?>employee-approve-modal?employee_id=' + employeeId + '&year=' + year + '&month=' + month)
        .then(response => response.text())
        .then(html => {
            const container = document.getElementById('modals-container');

            document.querySelectorAll('#modal, #modal-backdrop').forEach(function (el) {
                el.remove();
            });

            container.innerHTML = html;

            const scripts = container.querySelectorAll('script');
            scripts.forEach(script => {
                if (script.src) {
                    script.remove();
                    return;
                }

                if (script.textContent && script.textContent.indexOf('function newXHR') !== -1) {
                    script.remove();
                    return;
                }

                const newScript = document.createElement('script');
                newScript.textContent = script.textContent;
                document.body.appendChild(newScript);
                script.remove();
            });

            if (typeof lucide !== 'undefined') {
                lucide.createIcons();
            }

            const modal = document.getElementById('modal');
            const backdrop = document.getElementById('modal-backdrop');
            if (modal) {
                modal.classList.add('show');
            }
            if (backdrop) {
                backdrop.classList.add('show');
            }
        })
        .catch(error => {
            console.error('Error loading modal:', error);
            showToast('Error loading modal', 'error');
        });
}

function openWorkEntryModal(hashId) {
    if (typeof htmx === 'undefined') {
        return showWorkEntry(hashId);
    }

    document.querySelectorAll('#modal, #modal-backdrop').forEach(function (el) {
        el.remove();
    });

    htmx.ajax('GET', '<?= $adminLink ?>edit-modal/' + hashId, {
        target: '#modals-container',
        swap: 'innerHTML'
    });
}

function showWorkEntry(hashId) {
    window.location.href = '<?= $adminLink ?>show/' + hashId;
}

function showToast(message, type = 'info') {
    const toast = document.createElement('div');
    toast.className = `toast align-items-center text-white bg-${type === 'error' ? 'danger' : 'success'} border-0`;
    toast.setAttribute('role', 'alert');
    toast.innerHTML = `
        <div class="d-flex">
            <div class="toast-body">${message}</div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    `;
    
    let toastContainer = document.querySelector('.toast-container');
    if (!toastContainer) {
        toastContainer = document.createElement('div');
        toastContainer.className = 'toast-container position-fixed top-0 end-0 p-3';
        document.body.appendChild(toastContainer);
    }
    
    toastContainer.appendChild(toast);
    const bsToast = new bootstrap.Toast(toast);
    bsToast.show();
    
    toast.addEventListener('hidden.bs.toast', () => {
        toast.remove();
    });
}

function loadCalendarData() {
    const month = document.getElementById('calendarMonth').value;
    const year = document.getElementById('calendarYear').value;
    const employeeSearch = document.getElementById('employeeSearch').value.toLowerCase();
    const departmentFilterEl = document.getElementById('departmentFilter');
    const departmentFilter = departmentFilterEl ? departmentFilterEl.value : '';
    const attendanceFilter = document.getElementById('attendanceFilter').value;

    document.getElementById('calendar-container').innerHTML = `
        <div class="text-center py-5">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
            <div class="mt-2 text-muted"><?= lang('WorkEntries.loadingCalendar') ?></div>
        </div>
    `;
    
    fetch('<?= $adminLink ?>ajax-calendar?year=' + year + '&month=' + month)
        .then(response => response.text())
        .then(html => {
            document.getElementById('calendar-container').innerHTML = html;
            
            const statsDiv = document.getElementById('ajax-calendar-stats');
            if (statsDiv) {
                const elEntries = document.getElementById('stat-employees-with-entries');
                if (elEntries) elEntries.innerText = statsDiv.getAttribute('data-employees-with-entries');
                
                const elApproved = document.getElementById('stat-employees-approved');
                if (elApproved) elApproved.innerText = statsDiv.getAttribute('data-employees-approved');
                
                const elOvertime = document.getElementById('stat-employees-with-overtime');
                if (elOvertime) elOvertime.innerText = statsDiv.getAttribute('data-employees-with-overtime');
                
                const elOnhold = document.getElementById('stat-employees-onhold');
                if (elOnhold) elOnhold.innerText = statsDiv.getAttribute('data-employees-onhold');
                
                const skippedCount = parseInt(statsDiv.getAttribute('data-skipped-count') || '0', 10);
                const skippedAlert = document.getElementById('skippedEmployeesAlert');
                const skippedText = document.getElementById('skippedEmployeesText');
                if (skippedAlert && skippedText) {
                    if (skippedCount > 0) {
                        skippedText.innerText = skippedCount;
                        skippedAlert.style.setProperty('display', 'flex', 'important');
                    } else {
                        skippedAlert.style.setProperty('display', 'none', 'important');
                    }
                }
            }

            if (typeof lucide !== 'undefined') {
                lucide.createIcons();
            }

            document.getElementById('employeeSearch').value = employeeSearch;
            if (departmentFilterEl) {
                departmentFilterEl.value = departmentFilter;
            }
            document.getElementById('attendanceFilter').value = attendanceFilter;

            filterCalendar();
        })
        .catch(error => {
            console.error('Error loading calendar:', error);
            document.getElementById('calendar-container').innerHTML = `
                <div class="text-center py-5 text-danger">
                    <i data-lucide="alert-circle" class="mb-2" style="width: 48px; height: 48px;"></i>
                    <div><?= lang('WorkEntries.errorLoadingCalendar') ?></div>
                </div>
            `;
        });
}

function goToPreviousMonth() {
    const currentMonth = parseInt(document.getElementById('calendarMonth').value);
    const currentYear = parseInt(document.getElementById('calendarYear').value);
    
    let newMonth = currentMonth - 1;
    let newYear = currentYear;
    
    if (newMonth < 1) {
        newMonth = 12;
        newYear = currentYear - 1;
    }
    
    document.getElementById('calendarMonth').value = newMonth;
    document.getElementById('calendarYear').value = newYear;
    loadCalendarData();
}

function goToNextMonth() {
    const currentMonth = parseInt(document.getElementById('calendarMonth').value);
    const currentYear = parseInt(document.getElementById('calendarYear').value);
    
    let newMonth = currentMonth + 1;
    let newYear = currentYear;
    
    if (newMonth > 12) {
        newMonth = 1;
        newYear = currentYear + 1;
    }
    
    document.getElementById('calendarMonth').value = newMonth;
    document.getElementById('calendarYear').value = newYear;
    loadCalendarData();
}

function goToCurrentMonthAjax() {
    const now = new Date();
    const currentMonth = now.getMonth() + 1;
    const currentYear = now.getFullYear();
    
    document.getElementById('calendarMonth').value = currentMonth;
    document.getElementById('calendarYear').value = currentYear;
    loadCalendarData();
}

function loadImportModal() {
    fetch('<?= site_url(ADMIN_AREA . '/payroll/work-entries/loadImportModal') ?>')
        .then(response => response.text())
        .then(html => {
            const container = document.getElementById('modals-container');
            container.innerHTML = html;

            const scripts = container.querySelectorAll('script');
            scripts.forEach(script => {
                if (script.src) {
                    script.remove();
                    return;
                }

                if (script.textContent && script.textContent.indexOf('function newXHR') !== -1) {
                    script.remove();
                    return;
                }

                const newScript = document.createElement('script');
                newScript.textContent = script.textContent;
                document.body.appendChild(newScript);
                script.remove();
            });

            if (typeof lucide !== 'undefined') {
                lucide.createIcons();
            }

            const modal = document.getElementById('modal');
            const backdrop = document.getElementById('modal-backdrop');
            if (modal) {
                modal.classList.add('show');
            }
            if (backdrop) {
                backdrop.classList.add('show');
            }
        })
        .catch(error => {
            console.error('Error loading import modal:', error);
        });
}

function filterCalendar() {
    const employeeSearch = document.getElementById('employeeSearch').value.toLowerCase();
    const departmentFilterEl = document.getElementById('departmentFilter');
    const departmentFilter = departmentFilterEl ? departmentFilterEl.value : '';
    const attendanceFilter = document.getElementById('attendanceFilter').value;
    
    const employeeRows = document.querySelectorAll('.employee-row');
    let visibleCount = 0;
    
    employeeRows.forEach(row => {
        const employeeName = row.dataset.employeeName?.toLowerCase() || '';
        const employeeCode = row.dataset.employeeCode?.toLowerCase() || '';
        const employeeDepartment = row.dataset.department || '';
        
        let showRow = true;
        
        if (employeeSearch && !employeeName.includes(employeeSearch) && !employeeCode.includes(employeeSearch)) {
            showRow = false;
        }
        
        if (departmentFilter && employeeDepartment !== departmentFilter) {
            showRow = false;
        }
        
        if (attendanceFilter && showRow) {
            const hasMatchingAttendance = checkEmployeeAttendance(row, attendanceFilter);
            if (!hasMatchingAttendance) {
                showRow = false;
            }
        }
        
        if (showRow) {
            row.style.display = '';
            visibleCount++;
        } else {
            row.style.display = 'none';
        }
    });
    
    updateFilterSummary(visibleCount, employeeRows.length);
}

function checkEmployeeAttendance(employeeRow, attendanceFilter) {
    const dayCells = employeeRow.querySelectorAll('td:not(:first-child)');
    
    for (let cell of dayCells) {
        const hasAttendanceMatch = checkCellAttendance(cell, attendanceFilter);
        if (hasAttendanceMatch) {
            return true; 
        }
    }
    
    return false; 
}

function checkCellAttendance(cell, attendanceFilter) {
    switch (attendanceFilter) {
        case 'present':
            return cell.querySelector('.bg-success') !== null;
            
        case 'absent':
            return (cell.dataset.attendanceStatus || '') === 'Illegal Absent'
                || (cell.dataset.attendanceStatus || '') === 'Legal Absent'
                || cell.querySelector('.bg-danger') !== null;

        case 'illegal_absent':
            return (cell.dataset.attendanceStatus || '') === 'Illegal Absent' || cell.querySelector('.bg-danger') !== null;

        case 'legal_absent':
            return (cell.dataset.attendanceStatus || '') === 'Legal Absent' || cell.querySelector('div.bg-warning') !== null;
            
        case 'late':
            return parseInt(cell.dataset.lateMinutes || '0', 10) > 0;
            
        case 'early':
            return parseInt(cell.dataset.earlyMinutes || '0', 10) > 0;
            
        case 'overtime':
            return (cell.dataset.hasOvertime || '') === 'true' || Array.from(cell.querySelectorAll('.badge.bg-warning')).some(b => (b.textContent || '').trim() === 'OT');
            
        case 'onhold':
            return Array.from(cell.querySelectorAll('.badge.bg-warning.text-dark')).some(b => (b.textContent || '').trim() === '!');
            
         case 'unhired':
            return (cell.dataset.employmentStatus || 'Active') !== 'Active';
            
        default:
            return true;
    }
}

function clearFilters() {
    document.getElementById('employeeSearch').value = '';
    const departmentFilterEl = document.getElementById('departmentFilter');
    if (departmentFilterEl) {
        departmentFilterEl.value = '';
    }
    document.getElementById('attendanceFilter').value = '';
    
    const employeeRows = document.querySelectorAll('.employee-row');
    employeeRows.forEach(row => {
        row.style.display = '';
    });
    
    const filterSummary = document.getElementById('filterSummary');
    if (filterSummary) {
        filterSummary.style.display = 'none';
    }
}

function updateFilterSummary(visibleCount, totalCount) {
    const filterSummary = document.getElementById('filterSummary');
    const filterSummaryText = document.getElementById('filterSummaryText');

    if (!filterSummary || !filterSummaryText) {
        return;
    }
    
    if (visibleCount < totalCount) {
        filterSummaryText.textContent = `<?= lang('WorkEntries.showingEmployees') ?>`.replace(':visible', visibleCount).replace(':total', totalCount);
        filterSummary.style.display = 'block';
    } else {
        filterSummary.style.display = 'none';
    }
}

function loadDepartments() {
    const departments = <?= json_encode($departments ?? []) ?>;
    
    const departmentFilter = document.getElementById('departmentFilter');
    if (!departmentFilter) {
        return;
    }
    departments.forEach(dept => {
        const option = document.createElement('option');
        option.value = dept.id;
        option.textContent = dept.title;
        departmentFilter.appendChild(option);
    });
}

document.body.addEventListener('htmx:afterSwap', function (event) {
    if (!event.detail || !event.detail.target) {
        return;
    }

    if (event.detail.target.id !== 'modals-container') {
        return;
    }

    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }

    const modal = document.getElementById('modal');
    const backdrop = document.getElementById('modal-backdrop');
    if (modal) {
        modal.classList.add('show');
    }
    if (backdrop) {
        backdrop.classList.add('show');
    }
});

document.body.addEventListener('refreshWorkEntriesCalendar', function (ev) {
    const detail = ev.detail || {};

    if (detail.month) {
        const monthSelect = document.getElementById('calendarMonth');
        if (monthSelect) {
            monthSelect.value = detail.month;
        }
    }

    if (detail.year) {
        const yearSelect = document.getElementById('calendarYear');
        if (yearSelect) {
            yearSelect.value = detail.year;
        }
    }

    loadCalendarData();
});

function showWorkEntryGenerationLoader() {
    const loader = document.getElementById('workEntryGenerationLoader');
    if (!loader) {
        return;
    }

    loader.style.display = 'flex';
}

function hideWorkEntryGenerationLoader() {
    const loader = document.getElementById('workEntryGenerationLoader');
    if (!loader) {
        return;
    }

    loader.style.display = 'none';
}

window.addEventListener('pageshow', hideWorkEntryGenerationLoader);

function loadGenericModal(url) {
    fetch(url)
        .then(response => response.json())
        .then(data => {
            if (data.error) {
                if (typeof showErrorAlert !== 'undefined') {
                    showErrorAlert(data.error);
                } else {
                    alert(data.error);
                }
            } else if (data.html) {
                
                let modalContainer = document.getElementById('tempActionModalContainer');
                if (!modalContainer) {
                    modalContainer = document.createElement('div');
                    modalContainer.id = 'tempActionModalContainer';
                    document.body.appendChild(modalContainer);
                }
                modalContainer.innerHTML = '<div class="modal fade" id="tempActionModal" tabindex="-1" aria-hidden="true">' + data.html + '</div>';
                
                const modalElement = document.getElementById('tempActionModal');
                const modal = new bootstrap.Modal(modalElement);
                modal.show();
                
                modalElement.addEventListener('hidden.bs.modal', function () {
                    modalContainer.innerHTML = '';
                });

                if (typeof lucide !== 'undefined') {
                    lucide.createIcons();
                }
            }
        })
        .catch(error => {
            console.error(error);
        })
        .finally(() => {
            // hideLoading();
        });
}

function loadSkippedModal() {
    const year = document.getElementById('calendarYear').value;
    const month = document.getElementById('calendarMonth').value;
    const url = '<?= $adminLink ?>ajax-skipped-employees-modal?year=' + year + '&month=' + month;
    loadGenericModal(url);
}

document.addEventListener('DOMContentLoaded', function() {
    loadDepartments();
    loadCalendarData();

    hideWorkEntryGenerationLoader();
    
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }
});
</script>

<?= $this->endSection() ?>