<?php 
use App\Modules\Departments\Models\DepartmentsModel;
$departmentModel = new DepartmentsModel();
?>

<?php $this->extend('master') ?>
<?php $this->section('main') ?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

<style>
    #employeeTabs {
        margin-bottom: 0 !important;
        padding-top: 0 !important;
        padding-bottom: 0 !important;
    }
    #employeeTabs .nav-link {
        padding-top: 0.15rem !important;
        padding-bottom: 0.15rem !important;
    }
    #all-employees-pane > .col-12,
    #probation-pane > .col-12 {
        padding-top: 0 !important;
        margin-top: 0 !important;
    }
    .tab-content {
        padding-top: 0 !important;
        margin-top: 0 !important;
    }
</style>

<x-page-head>
    <div class="row align-items-center">
        <div class="col">
            <h2><?= lang('Hr.employeeTitle') ?></h2>
        </div>
        <?php if (auth()->user()->can('employees.create') || 
                  auth()->user()->inGroup('superadmin') ||
                  auth()->user()->inGroup('admin') || 
                  auth()->user()->inGroup('ceo')): ?>
            <div class="col-auto">
                <div class="d-flex align-items-center gap-2">
                    <a href="<?= url_to('employee-new') ?>" class="d-inline-flex align-items-center btn btn-primary px-4 py-2 text-decoration-none rounded-pill">
                        <i class="fas fa-plus me-2"></i><?= lang('Hr.newEmployeesTitle') ?>
                    </a>
                    <div class="dropdown">
                        <button class="btn btn-outline-secondary border-0 rounded-pill px-3 py-2" type="button" id="employeeOptions" data-bs-toggle="dropdown">
                            <i class="fas fa-ellipsis-v"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <a href="<?= url_to('employee-print-employee-list') ?>"
                                class="dropdown-item" 
                                target="_blank">
                                    <?= lang('Hr.employeePrint') ?>
                                </a>
                            </li>
                            <hr/>
                            <!--<li>
                                <button class="dropdown-item cursor-pointer" 
                                        hx-get=" //url_to('employee-employeeListDownload') ?>" 
                                        hx-target="#modals-container" 
                                        hx-swap="innerHTML">
                                     //lang('Hr.emplyeeExport') ?>
                                </button> -->
                            </li>
                            <hr/>
                            <li>
                                <button class="dropdown-item cursor-pointer" 
                                        hx-get="<?= url_to('employee-importEmployeeShow') ?>" 
                                        hx-target="#modals-container" 
                                        hx-swap="innerHTML">
                                    <?= lang('Hr.import') ?>
                                </button>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</x-page-head>

<!-- Stats Cards -->
<div class="row">
    <div class="col-md-6 pb-4">
        <div class="card h-100">
            <div class="card-body d-flex align-items-center">
                <div class="p-3 bg-primary-subtle text-primary rounded-circle me-4">
                    <i data-lucide="users-round"></i>
                </div>
                <div>
                    <h6 class="fs-2 text-dark mb-0"><?= $employeeStatusCounts ?></h6>
                    <h5 class="text-muted mb-1"><?= lang('Hr.totalActiveEmployees') ?></h5>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6 pb-4">
        <div class="card h-100">
            <div class="card-body d-flex align-items-center">
                <div class="p-3 bg-success-subtle text-success rounded-circle me-4">
                    <i data-lucide="shield-check"></i>
                </div>
                <div>
                    <h5 class="fs-2 text-dark mb-0"><?= $underPensionCount ?></h5>
                    <h5 class="text-muted mb-1"><?= lang('Hr.totalActiveUnderPension') ?></h5>
                </div>
            </div>
        </div>
    </div>
</div>

<x-admin-box>
        <ul class="nav nav-underline mb-0 py-0" id="employeeTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active text-dark fw-semibold py-1" id="all-employees-tab" data-bs-toggle="tab" 
                data-bs-target="#all-employees-pane" type="button" role="tab" aria-controls="all-employees-pane" aria-selected="true">
                <i data-lucide="users" class="me-1 text-secondary" style="width:16px;"></i> <?= lang('Hr.employees') ?>
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link text-secondary fw-medium py-1" id="probation-tab" data-bs-toggle="tab" 
                data-bs-target="#probation-pane" type="button" role="tab" aria-controls="probation-pane" aria-selected="false">
                <i data-lucide="user-check" class="me-1 text-muted" style="width:16px;"></i> <?= lang('Hr.probation') ?>
            </button>
        </li>
    </ul>

    <div class="tab-content pt-0 mt-0">

        <!-- ==================== ALL EMPLOYEES TAB ==================== -->
        <div class="tab-pane fade show active" id="all-employees-pane">
            
            <div class="col-12 pb-2" x-data="{ open: false }">
                <div class="d-flex justify-content-end">
                    <button id="filter-toggle-button" class="btn btn-light border d-flex align-items-center px-4 rounded-pill" type="button" @click="open = !open">
                        <i class="fas fa-sliders-h me-2"></i> Filters
                    </button>
                </div>

                <!-- Filter Panel -->
                <div id="filter-panel" x-show="open" class="w-100 w-md-75 w-lg-50 ms-auto mt-2">
                    <div class="card shadow-lg">
                        <div class="card-body p-4">
                            <h5 class="card-title mb-3"><?= lang('Hr.filterOptions') ?></h5>
                            <div class="row g-3">
                                <div class="col-md-12">
                                    <label for="search-filter" class="form-label"><?= lang('Hr.search') ?></label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0"><i class="fas fa-search text-muted"></i></span>
                                        <input type="search" id="search-filter" class="form-control border-start-0" placeholder="<?= lang('Hr.searchEmployees') ?>">
                                    </div>
                                </div>


                                <div class="col-md-3">
                                    <label for="job-title-filter" class="form-label"><?= lang('Hr.jobTitle') ?></label>
                                    <select id="job-title-filter" 
                                            class="form-select tom-select-position"
                                            placeholder="<?= lang('Hr.allTitles') ?? 'All Positions' ?>">
                                        <option value=""><?= lang('Hr.allTitles') ?? 'All Positions' ?></option>
                                        <?php 
                                        foreach ($positionsWithCounts as $pos) : 
                                        ?>
                                            <option value="<?= esc($pos['id']) ?>"><?= esc($pos['display']) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>


                                
                                <div class="col-md-3">
                                    <label for="department-filter" class="form-label"><?= lang('Hr.department') ?></label>
                                    <select 
                                        id="department-filter" 
                                        class="form-select tom-select-department" 
                                        placeholder="<?= lang('Hr.allDepartments') ?? 'All Departments' ?>">
                                        <option value=""><?= lang('Hr.allDepartments') ?? 'All Departments' ?></option>
                                        <?php 
                                        $departmentsWithCounts = $departmentModel->getDepartmentsWithEmployeeCounts();
                                        foreach ($departmentsWithCounts as $dept) : 
                                        ?>
                                            <option value="<?= esc($dept['id']) ?>"><?= esc($dept['display']) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <div class="col-md-3">
                                    <label for="branch-filter" class="form-label"><?= lang('Hr.branch') ?? 'Branch' ?></label>
                                    <select 
                                        id="branch-filter" 
                                        class="form-select tom-select-branch" 
                                        placeholder="<?= lang('Hr.allBranches') ?? 'All Branches' ?>">
                                        <option value=""><?= lang('Hr.allBranches') ?? 'All Branches' ?></option>
                                        <?php 
                                        foreach ($branchesWithCounts as $branch) : 
                                        ?>
                                            <option value="<?= esc($branch['id']) ?>"><?= esc($branch['display']) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <div class="col-md-3">
                                    <label for="gender-filter" class="form-label"><?= lang('Hr.gender') ?></label>
                                    <select id="gender-filter" class="form-select">
                                        <option value="">All</option>
                                        <option value="male"><?= lang('Hr.male') ?></option>
                                        <option value="female"><?= lang('Hr.female') ?></option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label for="status-filter" class="form-label"><?= lang('Hr.status') ?></label>
                                    <select id="status-filter" class="form-select">
                                        <option value=""><?= lang('Hr.allStatuses') ?></option>
                                        <option value="active">Active (<?= $activeEmployeeCount ?>)</option>
                                        <option value="probation">Probation (<?= $probationEmployeeCount ?>)</option>
                                        <option value="terminated">Terminated (<?= $terminatedEmployeeCount ?>)</option>
                                        <option value="suspended">Suspended (<?= $suspendedEmployeeCount ?>)</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label for="pension-filter" class="form-label"><?= lang('Hr.allowedPension') ?></label>
                                    <select id="pension-filter" class="form-select">
                                        <option value=""><?= lang('Hr.anyStatus') ?></option>
                                        <option value="Yes"><?= lang('Hr.yes') ?></option>
                                        <option value="No"><?= lang('Hr.no') ?></option>
                                    </select>
                                </div>
                                <!-- Hire Date -->
                                <div class="col-md-4">
                                    <label class="form-label"><?= lang('Hr.hireDate') ?></label>
                                    <div class="input-group">
                                        <input type="text" id="hire-from" class="form-control flatpickr" placeholder="From">
                                        <span class="input-group-text">to</span>
                                        <input type="text" id="hire-to" class="form-control flatpickr" placeholder="To">
                                    </div>
                                </div>
                                <!-- Birth Date -->
                                <div class="col-md-4">
                                    <label class="form-label"><?= lang('Hr.birthDate') ?></label>
                                    <div class="input-group">
                                        <input type="text" id="birth-from" class="form-control flatpickr" placeholder="From">
                                        <span class="input-group-text">to</span>
                                        <input type="text" id="birth-to" class="form-control flatpickr" placeholder="To">
                                    </div>
                                </div>
                                <!-- Salary -->
                                <div class="col-md-4">
                                    <label class="form-label"><?= lang('Hr.basicSalary') ?></label>
                                    <div class="input-group">
                                        <select id="salary-op" class="form-select" style="max-width:80px;">
                                            <option value="=">=</option>
                                            <option value=">">></option>
                                            <option value=">=">≥</option>
                                            <option value="<"><</option>
                                            <option value="<=">≤</option>
                                        </select>
                                        <input type="number" id="salary-amt" class="form-control" placeholder="Amount" min="0" step="0.01">
                                    </div>
                                </div>
                            </div>
                            <div class="d-flex justify-content-end gap-2 pt-4">
                                <button id="clear-filters-button" class="btn btn-light rounded-pill"><?= lang('Hr.clear') ?></button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table id="employees-table" class="table  table-hover align-middle">
                    <thead>
                        <tr>
                            <th><?= lang('Hr.employees') ?></th>
                            <th><?= lang('Hr.jobTitleAndDepartment') ?></th>
                            <th><?= lang('Hr.hire_date_tenure') ?></th>
                            <th><?= lang('Hr.supervisor') ?></th>
                            <th><?= lang('Hr.pensionStatus') ?></th>
                            <th><?= lang('Hr.status') ?></th>
                            <th class="text-end"><?= lang('Hr.actions') ?></th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>

        <!-- ==================== PROBATION TAB ==================== -->
        <div class="tab-pane fade" id="probation-pane">
            <div class="col-12 pt-0 pb-2" x-data="{ open: false }">
                
                <div class="d-flex justify-content-end">
                    <button id="probation-filter-toggle-button" class="btn btn-light border d-flex align-items-center px-4 rounded-pill" type="button" @click="open = !open">
                        <i class="fas fa-sliders-h me-2"></i> Filters
                    </button>
                </div>
                <!-- Probation Filter Panel -->
                <div id="probation-filter-panel" x-show="open" class="w-100 w-md-75 w-lg-50 ms-auto mt-2">
                    <div class="card shadow-lg">
                        <div class="card-body p-4">
                            <h5 class="card-title mb-3"><?= lang('Hr.filterOptions') ?></h5>
                            <div class="row g-3">

                                <div class="col-md-12">
                                    <label for="search-filter" class="form-label"><?= lang('Hr.search') ?></label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0"><i class="fas fa-search text-muted"></i></span>
                                        <input type="search" id="probation-search-filter" class="form-control border-start-0" placeholder="Search probation employees...">
                                    </div>
                                </div>


                                

                                <div class="col-md-6">
                                    <label for="probation-job-title-filter" class="form-label"><?= lang('Hr.jobTitle') ?></label>
                                    <select id="probation-job-title-filter" 
                                            class="form-select tom-select-position"
                                            placeholder="<?= lang('Hr.allTitles') ?? 'All Positions' ?>">
                                        <option value=""><?= lang('Hr.allTitles') ?? 'All Positions' ?></option>
                                        <?php 
                                        foreach ($positionsWithCounts as $pos) : 
                                        ?>
                                            <option value="<?= esc($pos['id']) ?>"><?= esc($pos['display']) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label for="probation-is-supervisor-filter" class="form-label"><?= lang('Hr.isSupervisor') ?></label>
                                    <select id="probation-is-supervisor-filter" class="form-select">
                                        <option value=""><?= lang('Hr.anyStatus') ?></option>
                                        <option value="Yes"><?= lang('Hr.yes') ?></option>
                                        <option value="No"><?= lang('Hr.no') ?></option>
                                    </select>
                                </div>
                            </div>
                            <div class="d-flex justify-content-end gap-2 pt-4">
                                <button id="probation-clear-filters-button" class="btn btn-light rounded-pill">Clear filters</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table id="probation-table" class="table  table-hover align-middle">
                    <thead>
                        <tr>
                            <th><?= lang('Hr.employee') ?></th>
                            <th><?= lang('Hr.jobTitle') ?></th>
                            <th><?= lang('Hr.hire_date_tenure') ?></th>
                            <th><?= lang('Hr.isSupervisor') ?></th>
                            <th><?= lang('Hr.daysLeft') ?></th>
                            <th class="text-end"><?= lang('Hr.actions') ?></th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
</x-admin-box>

<?php $this->endSection() ?>

<?php $this->section('scripts') ?>


<script>
// Lucide + Flatpickr
lucide.createIcons();
$(".flatpickr").flatpickr({ dateFormat: "Y-m-d", allowInput: true });

// ====================== DATA TABLES ======================
let employeesTable, probationTable;

let jobTitleTS, probationJobTS, departmentTS, branchTS;

$(document).ready(function() {

    // All Employees Table
    employeesTable = $('#employees-table').DataTable({
    responsive: false,
    processing: true,
    serverSide: false,
    ajax: {
        url: '<?= $adminLink ?>get-employees-data',
        dataSrc: 'data',
        data: function(d) {
            d.tab = 'all';
            d.job_title = $('#job-title-filter').val();
            d.gender = $('#gender-filter').val();
            d.status = $('#status-filter').val();
            d.pension = $('#pension-filter').val();
            d.hire_from = $('#hire-from').val();
            d.hire_to = $('#hire-to').val();
            d.birth_from = $('#birth-from').val();
            d.birth_to = $('#birth-to').val();
            d.salary_op = $('#salary-op').val();
            d.salary_amt = $('#salary-amt').val();
            d.search = $('#search-filter').val();
            d.department = $('#department-filter').val();
            d.branch = $('#branch-filter').val();
        }
    },
    order: [[0, 'asc']],
    pageLength: 25,
    columns: [
        { data: null, render: renderEmployeeName },
        { data: null, render: renderJobAndDept },
        { data: null, render: renderHireTenure },
        { data: null, render: renderSupervisorName, searchable: false },
        { data: null, render: renderPension },
        { data: null, render: renderStatus },
        { data: null, render: renderActions }
    ],

    layout: {
        topStart: {
            search: {
                placeholder: 'Search' // Custom search placeholder
            }
        },
        topEnd: ['pageLength', 'buttons'],
        bottomStart: 'info',
        bottomEnd: 'paging'
    },
    buttons: [
        {
            extend: 'excelHtml5',
            text: '<i class="fa fa-file-excel"></i> Export to Excel',
            title: 'Employee_list',
            className: 'btn btn-success btn-sm me-1',
            exportOptions: {
                columns: ':visible'
            }
        }

    ]
    
});
    
    // Probation Table
    probationTable = $('#probation-table').DataTable({
        processing: true,
        serverSide: false,
        ajax: {
            url: '<?= $adminLink ?>get-employees-data',
            dataSrc: 'data',
            data: function(d) {
                d.tab           = 'probation';
                d.job_title     = $('#probation-job-title-filter').val();
                d.is_supervisor = $('#probation-is-supervisor-filter').val();
                d.search        = $('#probation-search-filter').val();
                //d.department = $('#department-filter').val();
            }
        },
        order: [[0, 'asc']],
        pageLength: 25,
        columns: [
            { data: null, render: renderEmployeeName },
            { data: 'job_title_display' },
            { data: null, render: renderHireTenure },
            { data: null, render: renderSupervisorBadge },
            { data: null, render: renderDaysLeft },
            { data: null, render: renderActions }
        ],
        
        layout: {
            topStart: {
                search: {
                    placeholder: 'Search'
                }
            },
            topEnd: 'pageLength',
        },
        autoWidth: false,
        createdRow: function(row, data, dataIndex) {
        const daysLeft = calculateDaysLeft(data);
        if (daysLeft !== null && daysLeft <= 10) {
            $(row).addClass('table-danger');   // makes the WHOLE row red
        }
    }
    });

    // Real-time search
    $('#search-filter').on('keyup', () => employeesTable.ajax.reload());
    $('#probation-search-filter').on('keyup', () => probationTable.ajax.reload());

    // Filter changes
    $('#job-title-filter, #gender-filter, #status-filter, #pension-filter, #hire-from, #hire-to, #birth-from, #birth-to, #salary-op, #salary-amt,#department-filter,#branch-filter')
        .on('change', () => employeesTable.ajax.reload());

    $('#probation-job-title-filter, #probation-is-supervisor-filter')
        .on('change', () => probationTable.ajax.reload());

    // Clear buttons (also close Alpine panel)
    $('#clear-filters-button').on('click', function() {
            // Native inputs
            $('#search-filter').val('');
            $('#gender-filter').val('');
            $('#status-filter').val('');
            $('#pension-filter').val('');
            $('#hire-from').val(''); 
            $('#hire-to').val('');
            $('#birth-from').val(''); 
            $('#birth-to').val('');
            $('#salary-op').val('='); 
            $('#salary-amt').val('');

            // === TomSelect fields - direct instance clear ===
            if (jobTitleTS)  jobTitleTS.clear();
            if (departmentTS) departmentTS.clear();
            if (branchTS)    branchTS.clear();

            // Fallback (just in case)
            $('#job-title-filter, #department-filter, #branch-filter').val('');

            employeesTable.ajax.reload();

            // Close panel
            const panel = document.getElementById('filter-panel');
            const data = Alpine.$data(panel);
            if (data) data.open = false;
        });

        // PROBATION - Clear button
        $('#probation-clear-filters-button').on('click', function() {
            $('#probation-search-filter').val('');
            $('#probation-is-supervisor-filter').val('');

            if (probationJobTS) probationJobTS.clear();
            $('#probation-job-title-filter').val('');

            probationTable.ajax.reload();

            const panel = document.getElementById('probation-filter-panel');
            const data = Alpine.$data(panel);
            if (data) data.open = false;
        });

        // ====================== INITIALIZE TOMSELECT (moved BEFORE clear handlers in logic) ======================
        if (typeof TomSelect !== 'undefined') {

            // Department
            const deptEl = document.getElementById('department-filter');
            if (deptEl && !deptEl.tomselect) {
                departmentTS = new TomSelect(deptEl, {
                    controlClass: 'ts-control form-control',
                     copyClassesToDropdown: false,
                    // dropdownClass: 'ts-dropdown',
                    // optionClass: 'ts-option',
                    plugins: ['clear_button'],
                    maxOptions: 1500,
                    // searchField: ['text'],
                    sortField: [{field: 'text', direction: 'asc'}],
                    placeholder: deptEl.getAttribute('placeholder') || 'All Departments'
                });
            }

            // Job Title - All Employees
            const jobEl = document.getElementById('job-title-filter');
            if (jobEl && !jobEl.tomselect) {
                jobTitleTS = new TomSelect(jobEl, {
                    controlClass: 'ts-control form-control',
                    copyClassesToDropdown: false,
                    plugins: ['clear_button'],
                    maxOptions: 800,
                    placeholder: jobEl.getAttribute('placeholder') || 'All Positions'
                });
            }

            // Job Title - Probation
            const probJobEl = document.getElementById('probation-job-title-filter');
            if (probJobEl && !probJobEl.tomselect) {
                probationJobTS = new TomSelect(probJobEl, {
                    controlClass: 'ts-control form-control',
                    copyClassesToDropdown: false,
                    plugins: ['clear_button'],
                    maxOptions: 800,
                    placeholder: probJobEl.getAttribute('placeholder') || 'All Positions'
                });
            }

            // Branch
            const branchEl = document.getElementById('branch-filter');
            if (branchEl && !branchEl.tomselect) {
                branchTS = new TomSelect(branchEl, {
                    controlClass: 'ts-control form-control',
                    copyClassesToDropdown: false,
                    plugins: ['clear_button'],
                    maxOptions: 500,
                    placeholder: branchEl.getAttribute('placeholder') || 'All Branches'
                });
            }
        }
    });
</script>

<!-- Render Functions -->
<script>
function renderEmployeeName(data, type, row) {
    const initials = row.initials || 'N/A';
    const fullNameUpper = (row.full_name || '').toUpperCase();   

    return `
        <div class="d-flex align-items-center">
            <div class="rounded-circle fw-medium bg-light text-primary me-3 d-flex align-items-center justify-content-center" style="width:48px;height:48px;font-size:1.1rem;">${initials}</div>
            <div>
                <a href="<?= $adminLink ?>show/${row.hash_id}" class="fw-medium text-primary">${fullNameUpper}</a>
                <div class="small text-muted"> ${row.employee_code || ''}</div>
                <div class="small text-muted"> ${row.cell_phone || ''} ${row.email || ''}</div>
            </div>
        </div>`;
}

function renderJobAndDept(data, type, row) {
    return `<div class="fw-medium">${row.job_title_display}</div><div class="small text-muted">${row.department_display || ''}</div>`;
}

function renderHireTenure(data, type, row) {
    return `<div class="fw-medium">${row.hire_date_formatted}</div><div class="small text-muted">${row.tenure}</div>`;
}

function renderPension(data, type, row) {
    const hasValue = row.pension_rule_code && String(row.pension_rule_code).trim() !== '';
    return hasValue
        ? `<span class="badge bg-success-subtle text-secondary rounded-pill">Yes</span>`
        : `<span class="badge bg-secondary-subtle text-secondary rounded-pill">No</span>`;
}

function renderStatus(data, type, row) {
    let badge = '';
    switch(row.employment_status) {
        case 'active':    badge = 'bg-success'; break;
        case 'probation': badge = 'bg-info '; break;
        case 'terminated':badge = 'bg-danger '; break;
        case 'suspended': badge = 'bg-warning'; break;
        default:          badge = 'bg-light text-dark';
    }
    
    const statusText = (row.employment_status || '').toUpperCase();
    
    return `<span class="badge ${badge} rounded-pill px-3">${statusText}</span>`;
}

function renderSupervisorBadge(data, type, row) {
    return row.supervisor === 'Yes' 
        ? `<span class="badge bg-success-subtle text-success rounded-pill">Yes</span>`
        : `<span class="badge bg-secondary-subtle text-secondary rounded-pill">No</span>`;
}

// NEW FUNCTION - Supervisor Name in CAPITAL LETTERS
function renderSupervisorName(data, type, row) {
    return (row.supervisor_name || ' ').toUpperCase();   // ← mb_strtoupper equivalent
}

function renderActions(data, type, row) {
    return `
        <div class="dropdown">
            <button class="btn btn-default btn-sm dropdown-toggle btn-3-dots" data-bs-toggle="dropdown"></button>
            <ul class="dropdown-menu">
                <li><a href="<?= $adminLink ?>show/${row.hash_id}" class="dropdown-item">Show</a></li>
                <hr class="dropdown-divider">
                <li><a href="<?= $adminLink ?>edit/${row.hash_id}" class="dropdown-item">Edit</a></li>
            </ul>
        </div>`;
}

// ====================== WORKING DAYS & HOLIDAY CONFIGURATION ======================
const companyWorkingDays = <?= json_encode($workingDays ?? ['Mon', 'Tue', 'Wed', 'Thu', 'Fri']) ?>;
const holidayDates       = <?= json_encode($holidayDates ?? []) ?>;

const dayMap = {
    0: 'Sun', 1: 'Mon', 2: 'Tue', 3: 'Wed',
    4: 'Thu', 5: 'Fri', 6: 'Sat'
};

function dateToYMD(date) {
    const year = date.getFullYear();
    const month = String(date.getMonth() + 1).padStart(2, '0');
    const day = String(date.getDate()).padStart(2, '0');
    return `${year}-${month}-${day}`;
}

/**
 * Parse a YYYY-MM-DD string safely.
 * Returns null for invalid, empty, or "0000-00-00".
 */
function parseDate(dateString) {
    if (!dateString) return null;
    dateString = String(dateString).trim();
    if (dateString === '' || dateString === '0000-00-00') return null;
    // Remove any time part
    dateString = dateString.split(' ')[0];
    if (!/^\d{4}-\d{2}-\d{2}$/.test(dateString)) return null;

    const parts = dateString.split('-');
    const year = parseInt(parts[0], 10);
    const month = parseInt(parts[1], 10) - 1;
    const day = parseInt(parts[2], 10);
    const parsed = new Date(year, month, day);

    if (parsed.getFullYear() !== year || parsed.getMonth() !== month || parsed.getDate() !== day) {
        return null;
    }
    return parsed;
}

/**
 * Check if a given date is a working day (not weekend & not a holiday).
 */
function isWorkingDay(date, workingDaysList, holidays) {
    const dayName = dayMap[date.getDay()];
    const dateStr = dateToYMD(date);
    return workingDaysList.includes(dayName) && !holidays.includes(dateStr);
}

/**
 * Add N working days to a start date.
 * The start date itself is counted as the first working day if it is a working day.
 * Returns the end date (the date when the Nth working day is reached).
 */

function addWorkingDays(startDate, numWorkingDays, workingDaysList) {
    let date = new Date(startDate.getTime());
    date.setHours(0, 0, 0, 0);
    let added = 0;

    // Start counting from the day after hire date
    date.setDate(date.getDate() + 1);

    while (added < numWorkingDays) {
        if (isWorkingDay(date, workingDaysList, holidayDates)) {
            added++;
        }
        if (added < numWorkingDays) {
            date.setDate(date.getDate() + 1);
        }
    }
    return date;
}
/**
 * Calculate working days left from today until the end date.
 * Positive = days remaining, negative = days overdue.
 * Does NOT count today – counts from tomorrow onward.
 */
function calculateWorkingDaysLeft(today, endDate, workingDaysList, holidays) {
    let count = 0;
    let current = new Date(today.getTime());
    current.setHours(0, 0, 0, 0);
    const end = new Date(endDate.getTime());
    end.setHours(0, 0, 0, 0);

    if (current <= end) {
        // Future or today – count from tomorrow
        current.setDate(current.getDate() + 1);
        while (current <= end) {
            if (isWorkingDay(current, workingDaysList, holidays)) count++;
            current.setDate(current.getDate() + 1);
        }
    } else {
        // Overdue – count negative from yesterday backwards
        current.setDate(current.getDate() - 1);
        while (current >= end) {
            if (isWorkingDay(current, workingDaysList, holidays)) count--;
            current.setDate(current.getDate() - 1);
        }
    }
    return count;
}

/**
 * MAIN FUNCTION – used by the DataTable to display days left.
 * Priority: manual probation_end_date > automatic from hire_date.
 */
function calculateDaysLeft(row) {
    const today = new Date();
    today.setHours(0, 0, 0, 0);

    // 1. If manual probation_end_date is provided, use calendar days difference
    if (row.probation_end_date) {
        const manualEnd = parseDate(row.probation_end_date);
        if (manualEnd && !isNaN(manualEnd.getTime())) {
            manualEnd.setHours(0, 0, 0, 0);
            // Simple calendar days (positive = future, negative = overdue)
            const diffTime = manualEnd - today;
            const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
            return diffDays;
        }
    }

    // 2. Automatic calculation from hire date (working days only)
    const hireStr = row.hire_date;
    if (!hireStr) return null;

    const hireDate = parseDate(hireStr);
    if (!hireDate || isNaN(hireDate.getTime())) return null;

    const isSupervisor = String(row.supervisor).trim().toLowerCase() === 'yes';
    const probationWorkingDays = isSupervisor ? 90 : 60;

    const endDate = addWorkingDays(hireDate, probationWorkingDays, companyWorkingDays);
    endDate.setHours(0, 0, 0, 0);

    return calculateWorkingDaysLeft(today, endDate, companyWorkingDays, holidayDates);
}

/**
 * Render the Days Left column for the probation table.
 */
function renderDaysLeft(data, type, row) {
    const daysLeft = calculateDaysLeft(row);
    if (daysLeft === null) {
        return '<span class="fw-bold text-muted">N/A</span>';
    }
    if (daysLeft <= 10) {
        return `<span class="fw-bold text-danger">${daysLeft}</span>`;
    }
    if (daysLeft < 0) {
        return `<span class="fw-bold text-danger">${daysLeft}</span>`;
    }
    return `<span class="fw-bold">${daysLeft}</span>`;
}
</script>
<?php $this->endSection() ?>