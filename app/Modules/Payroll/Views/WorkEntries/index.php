<?= $this->extend('master') ?>

<?= $this->section('main') ?>
<div class="container-fluid px-4 py-3">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1"><?= lang('WorkEntries.workEntriesTitle') ?></h1>
            <p class="text-muted mb-0"><?= lang('WorkEntries.manageWorkEntries') ?></p>
        </div>
        <div class="d-flex gap-2">
            <button type="button" class="btn btn-primary" onclick="loadGenerateModal()">
                <i data-lucide="plus" class="me-2"></i><?= lang('WorkEntries.generateWorkEntries') ?>
            </button>
            <button type="button" class="btn btn-success" onclick="loadImportModal()">
                <i data-lucide="upload" class="me-1" style="width: 16px; height: 16px;"></i>
                <?= lang('WorkEntries.importAttendance') ?>
            </button>
            <button type="button" class="btn btn-warning" onclick="showMassApprovalModal()">
                <i data-lucide="check-check" class="me-1" style="width: 16px; height: 16px;"></i>
                Mass Approve
            </button>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body px-4 py-3">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-primary bg-opacity-10 p-3 rounded">
                                <i data-lucide="calendar" class="text-primary" style="width: 24px; height: 24px;"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="text-muted mb-1"><?= lang('WorkEntries.totalEntries') ?></h6>
                            <h4 class="mb-0"><?= number_format($stats['total_entries']) ?></h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body px-4 py-3">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-info bg-opacity-10 p-3 rounded">
                                <i data-lucide="clock" class="text-info" style="width: 24px; height: 24px;"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="text-muted mb-1"><?= lang('WorkEntries.thisMonth') ?></h6>
                            <h4 class="mb-0"><?= number_format($stats['current_month_entries']) ?></h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body px-4 py-3">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-warning bg-opacity-10 p-3 rounded">
                                <i data-lucide="clock-3" class="text-warning" style="width: 24px; height: 24px;"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="text-muted mb-1"><?= lang('WorkEntries.pendingApproval') ?></h6>
                            <h4 class="mb-0"><?= number_format($stats['pending_approvals']) ?></h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body px-4 py-3">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-success bg-opacity-10 p-3 rounded">
                                <i data-lucide="check-circle" class="text-success" style="width: 24px; height: 24px;"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="text-muted mb-1"><?= lang('WorkEntries.approved') ?></h6>
                            <h4 class="mb-0"><?= number_format($stats['approved_entries']) ?></h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

    </div>
       <!-- Calendar Navigation -->
       <div class="card border-0 shadow-sm">
       <div class="card-header bg-white border-0 px-4 py-3">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div class="d-flex align-items-center gap-3">
            <h5 class="mb-0"><?= lang('WorkEntries.workEntriesCalendar') ?></h5>
            <div class="d-flex align-items-center gap-2">
                <select id="calendarMonth" class="form-select form-select-sm" style="width: 120px;" onchange="loadCalendarData()">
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
                <select id="calendarYear" class="form-select form-select-sm" style="width: 90px;" onchange="loadCalendarData()">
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
        <div class="col-md-3">
            <label for="departmentFilter" class="form-label small text-muted mb-1"><?= lang('WorkEntries.department') ?></label>
            <select class="form-select form-select-sm" id="departmentFilter" onchange="filterCalendar()">
                <option value=""><?= lang('WorkEntries.allDepartments') ?></option>
            </select>
        </div>

        <!-- Attendance Filter -->
        <div class="col-md-3">
            <label for="attendanceFilter" class="form-label small text-muted mb-1"><?= lang('WorkEntries.attendanceStatus') ?></label>
            <select class="form-select form-select-sm" id="attendanceFilter" onchange="filterCalendar()">
                <option value=""><?= lang('WorkEntries.allStatus') ?></option>
                <option value="present"><?= lang('WorkEntries.present') ?></option>
                <option value="absent"><?= lang('WorkEntries.absent') ?></option>
                <option value="late"><?= lang('WorkEntries.late') ?></option>
                <option value="overtime"><?= lang('WorkEntries.overtime') ?></option>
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
                                <small><?= lang('WorkEntries.absent') ?></small>
                            </div>
                        </div>
                        <div class="col-md-3 mb-2">
                            <div class="d-flex align-items-center">
                                <div class="bg-secondary rounded me-2" style="width: 20px; height: 12px;"></div>
                                <small><?= lang('WorkEntries.notClocked') ?></small>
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

<script>
function loadGenerateModal() {
    const month = document.getElementById('calendarMonth').value;
    const year  = document.getElementById('calendarYear').value;

    fetch('<?= $adminLink ?>generate-modal?year=' + year + '&month=' + month)
        .then(response => response.text())
        .then(html => {
            const container = document.getElementById('modals-container');
            container.innerHTML = html;
            
            // Execute scripts in the loaded HTML
            const scripts = container.querySelectorAll('script');
            scripts.forEach(script => {
                const newScript = document.createElement('script');
                if (script.src) {
                    newScript.src = script.src;
                } else {
                    newScript.textContent = script.textContent;
                }
                document.body.appendChild(newScript);
                script.remove();
            });
            
            if (typeof lucide !== 'undefined') {
                lucide.createIcons();
            }
            
            const modal = new bootstrap.Modal(document.getElementById('generateModal'));
            modal.show();
        })
        .catch(error => {
            console.error('Error loading modal:', error);
            showToast('Error loading modal', 'error');
        });
}

function showWorkEntryGenerationLoader() {
    // Create loading overlay
    const overlay = document.createElement('div');
    overlay.id = 'workEntryGenerationLoader';
    overlay.style.cssText = `
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.8);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 9999;
        backdrop-filter: blur(5px);
    `;
    
    overlay.innerHTML = `
        <div style="
            background: white;
            border-radius: 16px;
            padding: 40px 60px;
            text-align: center;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            max-width: 500px;
            animation: fadeInScale 0.3s ease-out;
        ">
            <div style="margin-bottom: 24px;">
                <div class="spinner-border text-primary" role="status" style="width: 4rem; height: 4rem; border-width: 0.3rem;">
                    <span class="visually-hidden">Loading...</span>
                </div>
            </div>
            <h4 style="color: #2c3e50; margin-bottom: 12px; font-weight: 600;">Generating Work Entries</h4>
            <p style="color: #6c757d; margin-bottom: 20px; font-size: 15px;">Please wait while we generate work entries for all employees...</p>
            <div style="
                background: #f8f9fa;
                border-radius: 8px;
                padding: 16px;
                margin-top: 20px;
            ">
                <div style="display: flex; align-items: center; justify-content: center; gap: 8px; color: #495057; font-size: 14px;">
                    <div class="spinner-grow spinner-grow-sm text-primary" role="status"></div>
                    <span>Processing employee attendance data...</span>
                </div>
            </div>
            <p style="color: #95a5a6; margin-top: 20px; margin-bottom: 0; font-size: 13px;">
                <i data-lucide="info" style="width: 14px; height: 14px; margin-right: 4px;"></i>
                This may take a few moments depending on the date range and number of employees
            </p>
        </div>
    `;
    
    // Add animation keyframes
    const style = document.createElement('style');
    style.textContent = `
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
    `;
    document.head.appendChild(style);
    
    document.body.appendChild(overlay);
    
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }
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
            if (typeof lucide !== 'undefined') {
                lucide.createIcons();
            }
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
            document.body.insertAdjacentHTML('beforeend', html);
            const modal = new bootstrap.Modal(document.getElementById('importModal'));
            modal.show();
        })
        .catch(error => {
            console.error('Error loading import modal:', error);
        });
}
function filterCalendar() {
    const employeeSearch = document.getElementById('employeeSearch').value.toLowerCase();
    const departmentFilter = document.getElementById('departmentFilter').value;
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
            return cell.querySelector('.bg-danger') !== null;
            
        case 'late':
             const presentDiv = cell.querySelector('.bg-success');
            if (presentDiv && presentDiv.title) {
                return presentDiv.title.toLowerCase().includes('late');
            }
            return false;
            
        case 'overtime':
            return cell.querySelector('.badge.bg-warning') !== null;
            
        default:
            return true;
    }
}
function clearFilters() {
    document.getElementById('employeeSearch').value = '';
    document.getElementById('departmentFilter').value = '';
    document.getElementById('attendanceFilter').value = '';
    
    const employeeRows = document.querySelectorAll('.employee-row');
    employeeRows.forEach(row => {
        row.style.display = '';
    });
    
    document.getElementById('filterSummary').style.display = 'none';
}

function updateFilterSummary(visibleCount, totalCount) {
    const filterSummary = document.getElementById('filterSummary');
    const filterSummaryText = document.getElementById('filterSummaryText');
    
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
    departments.forEach(dept => {
        const option = document.createElement('option');
        option.value = dept.id;
        option.textContent = dept.title;
        departmentFilter.appendChild(option);
    });
}
function showMassApprovalModal() {
    const month = document.getElementById('calendarMonth').value;
    const year = document.getElementById('calendarYear').value;
    const monthName = document.getElementById('calendarMonth').options[document.getElementById('calendarMonth').selectedIndex].text;
    
    const departments = <?= json_encode($departments ?? []) ?>;
    
    let departmentOptions = '<option value="">All Departments</option>';
    departments.forEach(dept => {
        departmentOptions += `<option value="${dept.id}">${dept.title}</option>`;
    });
    
    const modalHtml = `
        <div class="modal fade" id="massApprovalModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">
                            <i data-lucide="check-check" class="me-2" style="width: 20px; height: 20px;"></i>
                            Mass Approve Work Entries
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="alert alert-warning">
                            <i data-lucide="alert-triangle" class="me-2" style="width: 16px; height: 16px;"></i>
                            <strong>Warning:</strong> This will approve all pending work entries for the selected period.
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Period</label>
                            <input type="text" class="form-control" value="${monthName} ${year}" readonly>
                        </div>
                        
                        <div class="mb-3">
                            <label for="massApproveDepartment" class="form-label">Department (Optional)</label>
                            <select class="form-select" id="massApproveDepartment">
                                ${departmentOptions}
                            </select>
                            <small class="text-muted">Leave empty to approve all departments</small>
                        </div>
                        
                        <div class="alert alert-info mb-0">
                            <i data-lucide="info" class="me-2" style="width: 16px; height: 16px;"></i>
                            Only work entries with "Logged" status will be approved.
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="button" class="btn btn-warning" onclick="confirmMassApproval()">
                            <i data-lucide="check-check" class="me-1" style="width: 16px; height: 16px;"></i>
                            Approve All
                        </button>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    document.getElementById('modals-container').innerHTML = modalHtml;
    const modal = new bootstrap.Modal(document.getElementById('massApprovalModal'));
    modal.show();
    
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }
}

function confirmMassApproval() {
    const month = document.getElementById('calendarMonth').value;
    const year = document.getElementById('calendarYear').value;
    const departmentId = document.getElementById('massApproveDepartment').value;
    
    const button = event.target.closest('button');
    const originalHtml = button.innerHTML;
    button.disabled = true;
    button.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Processing...';
    
    const formData = new FormData();
    formData.append('year', year);
    formData.append('month', month);
    if (departmentId) {
        formData.append('department_id', departmentId);
    }
    
    fetch('<?= $adminLink ?>mass-approve', {
        method: 'POST',
        body: formData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        button.disabled = false;
        button.innerHTML = originalHtml;
        
        if (data.success) {
            showToast(data.message, 'success');
            const modal = bootstrap.Modal.getInstance(document.getElementById('massApprovalModal'));
            modal.hide();
            
            // Reload calendar to show updated statuses
            setTimeout(() => {
                loadCalendarData();
            }, 500);
        } else {
            showToast(data.message || 'Failed to approve work entries', 'error');
        }
    })
    .catch(error => {
        button.disabled = false;
        button.innerHTML = originalHtml;
        console.error('Error:', error);
        showToast('An error occurred during mass approval', 'error');
    });
}

document.addEventListener('DOMContentLoaded', function() {
    loadDepartments();
    loadCalendarData();
    
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }
});
</script>

<?= $this->endSection() ?>