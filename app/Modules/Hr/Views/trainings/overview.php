

<?php $this->extend('master') ?>
<?php $this->section('main') ?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<script src="https://unpkg.com/lucide@latest"></script>
<style>
    /* Custom UI Polish */
    :root {
        --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        --success-gradient: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
        --warning-gradient: linear-gradient(135deg, #f6d365 0%, #fda085 100%);
        --info-gradient: linear-gradient(135deg, #89f7fe 0%, #66a6ff 100%);
    }

    /* Stats Card Styling */
    .stats-card {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        border-radius: 1rem;
        overflow: hidden;
    }
    .stats-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.08) !important;
    }
    .icon-wrapper {
        width: 48px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    }
    .icon-wrapper svg {
        width: 24px;
        height: 24px;
        stroke-width: 2.5;
    }

    /* Filters */
    .filter-bar {
        background: #fff;
        padding: 0.75rem;
        border-radius: 0.75rem;
        box-shadow: 0 2px 4px rgba(0,0,0,0.02);
        border: 1px solid rgba(0,0,0,0.05);
    }

    /* Chart & Section Cards */
    .dashboard-card {
        border-radius: 1rem;
        border: 1px solid rgba(0,0,0,0.05);
    }
    .card-header-clean {
        background: transparent;
        border-bottom: 1px solid rgba(0,0,0,0.05);
        padding: 1.25rem 1.5rem;
    }
    .card-header-clean h5 {
        margin: 0;
        font-weight: 600;
        color: #334155;
    }

</style>

<x-page-head>
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <a href="<?= site_url(ADMIN_AREA . '/trainings') ?>" class="text-decoration-none text-secondary small mb-2 d-inline-block">
                <i class="fas fa-arrow-left me-1"></i> Back to Training
            </a>
            <h2 class="fw-bold text-dark mb-1"><?= $pageTitle ?></h2>
            <p class="text-muted mb-0">
                Data Period: <span class="badge bg-light text-dark border ms-1" id="period-label"><?= $periodTitle ?></span>
            </p>
        </div>

        <div class="filter-bar d-flex gap-2 align-items-center flex-wrap">
            <div class="d-flex align-items-center text-muted small me-2">
                <i data-lucide="filter" class="me-1" style="width:16px"></i> Filters:
            </div>
            <select id="filterChart" class="form-select" style="width: auto;">
                <option value="this_month" <?= $filter === 'this_month' ? 'selected' : '' ?>>This Month</option>
                <option value="past_30" <?= $filter === 'past_30' ? 'selected' : '' ?>>Past 30 Days</option>
                <option value="past_60" <?= $filter === 'past_60' ? 'selected' : '' ?>>Past 60 Days</option>
                <option value="past_90" <?= $filter === 'past_90' ? 'selected' : '' ?>>Past 90 Days</option>
                <option value="custom">Custom Range</option>
            </select>

            <div class="d-flex gap-2">
                <input type="text" id="start_date" class="form-control flatpickr" placeholder="Start Date" style="width: 140px;">
                <input type="text" id="end_date" class="form-control flatpickr" placeholder="End Date" style="width: 140px;">
            </div>

            <button id="applyFilter" class="btn btn-primary btn-sm px-3 rounded-3">
                 Apply
            </button>  
        </div>
    </div>
</x-page-head>

    <div class="row g-4 mb-5">
    <div class="col-md-6 col-xl-3">
        <div class="card stats-card h-100 border-0 shadow-sm">
            <div class="card-body p-4">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-muted mb-2 fw-medium small text-uppercase ls-1">Scheduled</p>
                        <h3 class="mb-0 fw-bold text-dark"><?= $scheduledThisMonth ?></h3>
                    </div>
                    <div class="icon-wrapper text-white" style="background: var(--success-gradient)">
                        <i data-lucide="calendar-check"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="card stats-card h-100 border-0 shadow-sm">
            <div class="card-body p-4">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-muted mb-2 fw-medium small text-uppercase ls-1">Total Requests</p>
                        <h3 class="mb-0 fw-bold text-dark"><?= $requestsThisMonth ?></h3>
                    </div>
                    <div class="icon-wrapper text-white" style="background: var(--primary-gradient)">
                        <i data-lucide="file-text"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="card stats-card h-100 border-0 shadow-sm">
            <div class="card-body p-4">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-muted mb-2 fw-medium small text-uppercase ls-1">External Pending</p>
                        <h3 class="mb-0 fw-bold text-dark"><?= $externalPending ?></h3>
                    </div>
                    <div class="icon-wrapper text-white" style="background: var(--warning-gradient)">
                        <i data-lucide="external-link"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="card stats-card h-100 border-0 shadow-sm">
            <div class="card-body p-4">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-muted mb-2 fw-medium small text-uppercase ls-1">Completed</p>
                        <h3 class="mb-0 fw-bold text-dark"><?= $completedThisMonth ?></h3>
                    </div>
                    <div class="icon-wrapper text-white" style="background: var(--info-gradient)">
                        <i data-lucide="check-circle-2"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


        <div class="row row-cols-1 row-cols-lg-2 g-4 mb-5">
    <div class="col">
        <div class="card dashboard-card shadow-sm h-100">
            <div class="card-header-clean">
                <h5>Training Status</h5>
            </div>
            <div class="card-body">
                <div id="donut_chart" style="height: 350px;"></div>
            </div>
        </div>
    </div>

    <div class="col">
        <div class="card dashboard-card shadow-sm h-100">
            <div class="card-header-clean">
                <h5>Requests by Branch</h5>
            </div>
            <div class="card-body">
                <div id="branch_chart" style="height: 350px;"></div>
            </div>
        </div>
    </div>

    <div class="col">
        <div class="card dashboard-card shadow-sm h-100">
            <div class="card-header-clean">
                <h5>Requests by Department</h5>
            </div>
            <div class="card-body">
                <div id="department_chart" style="height: 350px;"></div>
            </div>
        </div>
    </div>

    <div class="col">
        <div class="card dashboard-card shadow-sm h-100">
            <div class="card-header-clean">
                <h5>Top Requesting Employees</h5>
            </div>
            <div class="card-body">
                <div id="employee_chart" style="height: 350px;"></div>
            </div>
        </div>
    </div>
</div>


<!-- ==================== CALENDAR BOX (Separate & Always Visible) ==================== -->
<x-admin-box>
    <h4 class="mb-3">
        <i data-lucide="calendar" class="align-text-bottom me-2"></i>
        Training Schedule Calendar
    </h4>
    <div class="card border-0 shadow-sm">
        <style>
                        .legend-dot { width:12px; height:12px; border-radius:50%; display:inline-block; box-shadow:0 1px 2px rgba(0,0,0,0.08); }
                        .legend-item small { font-size:.85rem; }
                        .legend-dot.draft { background:#6c757d; }           /* gray */
                        .legend-dot.scheduled { background:#198754; }       /* green (bootstrap success) */
                        .legend-dot.approved { background:#198754; }        /* green */
                        .legend-dot.pending { background: #ffc107;}
                        .legend-dot.rejected { background: #ff2407ff;}
                        .legend-dot.completedtraning { background: #0066ffff;}
                        .legend-dot.completed {background: purple;}      /* green */
                        @media (max-width:576px){ .legend-item small { font-size:.78rem } }
                    </style>

                    <div class="d-flex flex-wrap gap-3 align-items-center mb-3">
                      

                    

                        <div class="legend-item d-flex align-items-center">
                            <span class="legend-dot approved me-2"></span>
                            <small class="text-success">Scheduled</small>
                        </div>

                        <div class="legend-item d-flex align-items-center">
                            <span class="legend-dot completed me-2"></span>
                            <small class="">External traning</small>
                        </div>

                        <div class="legend-item d-flex align-items-center">
                            <span class="legend-dot completedtraning me-2"></span>
                            <small class="text-success">Completed</small>
                        </div>

                         <div class="legend-item d-flex align-items-center">
                            <span class="legend-dot pending me-2"></span>
                            <small class="">Pending</small>
                        </div>

                        <div class="legend-item d-flex align-items-center">
                            <span class="legend-dot rejected me-2"></span>
                            <small class="">Rejected</small>
                        </div>


                    </div>
        <div class="card-body p-4">
            <div id="fullcalendar"></div>
        </div>
    </div>
</x-admin-box>






<!-- 2. Breakdown Tabs (Same pattern) -->
<x-admin-box>
    <h4 class="mb-4">Training Requests Breakdown</h4>

    <!-- Tabs: By Branch / Department / Employee -->
    <ul class="nav nav-underline mb-4" id="breakdownTabs" role="tablist">
        <li class="nav-item">
            <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#breakdown-branch">
                By Branch
            </button>
        </li>
        <li class="nav-item">
            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#breakdown-dept">
                By Department
            </button>
        </li>
        <li class="nav-item">
            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#breakdown-emp">
                By Employee
            </button>
        </li>
    </ul>

    <div class="tab-content">
        <!-- ==================== BY BRANCH ==================== -->
        <div class="tab-pane fade show active" id="breakdown-branch">
            <div class="d-flex justify-content-end mb-3">
                <div class="position-relative w-100 w-md-50 w-lg-40">
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0"><i class="fas fa-search text-muted"></i></span>
                        <input type="search" id="branch-search" class="form-control border-start-0" placeholder="Search in branch...">
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover table-sm" id="branch-breakdown-table">
                    <thead class="table-light">
                        <tr>
                            <th>Branch</th>
                            <th>Training</th>
                            <th>Requested</th>
                            <th>Start Date</th>
                            <th>End Date</th>
                            <th>Duration</th>
                            <th>Cost</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($byBranch ?? [] as $branchName => $list): ?>
                            <?php foreach ($list as $t): ?>
                                <tr>
                                    <td><strong><?= esc($branchName) ?></strong></td>
                                    <td><?= esc($t->name) ?></td>
                                    <td data-order="<?= strtotime($t->created_at) ?>">
                                        <?= date('M d, Y', strtotime($t->created_at)) ?>
                                    </td>
                                    <td><?= date('M d, Y', strtotime($t->start_date)) ?></td>
                                    <td><?= date('M d, Y', strtotime($t->end_date)) ?></td>
                                    <td>
                                        <?php
                                            $start = strtotime($t->start_date);
                                            $end   = strtotime($t->end_date);

                                            // Calculate day difference (+1 to include both start & end dates)
                                            $days = round(($end - $start) / 86400) + 1;
                                        ?>

                                        <?= $days ?> days
                                    </td>
                                    <td><?= $t->estimated_cost ?></td>
                                    
                                    <td>
                                        <?php
                                            $status = strtolower($t->status);

                                            // Badge colors based on status
                                            switch ($status) {
                                                case 'rejected':
                                                    $badgeClass = 'bg-danger'; // red
                                                    break;

                                                case 'draft':
                                                    $badgeClass = 'bg-secondary'; // gray
                                                    break;

                                                case 'schedule':
                                                case 'scheduled':
                                                case 'completed':
                                                    $badgeClass = 'bg-success'; // green
                                                    break;

                                                case 'ceo pending':
                                                case 'ceo_pending':
                                                case 'ceopending':
                                                    $badgeClass = 'bg-secondary'; // custom purple class (added below)
                                                    break;

                                                case 'pending':
                                                default:
                                                    $badgeClass = 'bg-warning text-dark'; // yellow
                                                    break;
                                            }
                                        ?>

                                        <span class="badge <?= $badgeClass ?>">
                                            <?=  ucfirst(str_replace('_', ' ', $t->status))  ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- ==================== BY DEPARTMENT ==================== -->
        <div class="tab-pane fade" id="breakdown-dept">
            <div class="d-flex justify-content-end mb-3">
                <div class="position-relative w-100 w-md-50 w-lg-40">
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0"><i class="fas fa-search text-muted"></i></span>
                        <input type="search" id="dept-search" class="form-control border-start-0" placeholder="Search in department...">
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover table-sm" id="dept-breakdown-table">
                    <thead class="table-light">
                        <tr>
                            <th>Department</th>
                            <th>Employee</th>
                            <th>Training</th>
                            <th>Requested</th>
                            <th>Start Date</th>
                            <th>End Date</th>
                            <th>Duration</th>
                            <th>Cost</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($byDepartment ?? [] as $deptName => $list): ?>
                            <?php foreach ($list as $t): ?>
                                <tr>
                                    <td><strong><?= esc($deptName) ?></strong></td>
                                    <td><?= esc($t->first_name . ' ' . $t->last_name) ?></td>
                                    <td><?= esc($t->name) ?></td>
                                    <td data-order="<?= strtotime($t->created_at) ?>">
                                        <?= date('M d, Y', strtotime($t->created_at)) ?>
                                    </td>
                                    <td><?= date('M d, Y', strtotime($t->start_date)) ?></td>
                                    <td><?= date('M d, Y', strtotime($t->end_date)) ?></td>
                                    <td>
                                        <?php
                                            $start = strtotime($t->start_date);
                                            $end   = strtotime($t->end_date);

                                            // Calculate day difference (+1 to include both start & end dates)
                                            $days = round(($end - $start) / 86400) + 1;
                                        ?>

                                        <?= $days ?> days
                                    </td>
                                    <td><?= $t->estimated_cost ?></td>
                                    <td>
                                        <?php
                                            $status = strtolower($t->status);

                                            // Badge colors based on status
                                            switch ($status) {
                                                case 'rejected':
                                                    $badgeClass = 'bg-danger'; // red
                                                    break;

                                                case 'draft':
                                                    $badgeClass = 'bg-secondary'; // gray
                                                    break;

                                                case 'schedule':
                                                case 'scheduled':
                                                case 'completed':
                                                    $badgeClass = 'bg-success'; // green
                                                    break;

                                                case 'ceo pending':
                                                case 'ceo_pending':
                                                case 'ceopending':
                                                    $badgeClass = 'bg-secondary'; // custom purple class (added below)
                                                    break;

                                                case 'pending':
                                                default:
                                                    $badgeClass = 'bg-warning text-dark'; // yellow
                                                    break;
                                            }
                                        ?>

                                        <span class="badge <?= $badgeClass ?>">
                                            <?=  ucfirst(str_replace('_', ' ', $t->status))  ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- ==================== BY EMPLOYEE ==================== -->
        <div class="tab-pane fade" id="breakdown-emp">
            <div class="d-flex justify-content-end mb-3">
                <div class="position-relative w-100 w-md-50 w-lg-40">
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0"><i class="fas fa-search text-muted"></i></span>
                        <input type="search" id="emp-search" class="form-control border-start-0" placeholder="Search employee...">
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover table-sm" id="emp-breakdown-table">
                    <thead class="table-light">
                        <tr>
                            <th>Employee</th>
                            <th>Department</th>
                            <th>Training</th>
                            <th>Requested</th>
                            <th>Start Date</th>
                            <th>End Date</th>
                            <th>Duration</th>
                            <th>Cost</th>
                            <th>Job Title</th>
                            <th>Job Grade</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($byEmployee ?? [] as $empName => $list): ?>
                            <?php foreach ($list as $t): ?>
                                <tr>
                                    <td><strong><?= esc($empName) ?></strong></td>
                                    <td><?= esc($t->department_name ?? '—') ?></td>
                                    <td><?= esc($t->name) ?></td>
                                    <td data-order="<?= strtotime($t->created_at) ?>">
                                        <?= date('M d, Y', strtotime($t->created_at)) ?>
                                    </td>
                                    <td><?= date('M d, Y', strtotime($t->start_date)) ?></td>
                            <td><?= date('M d, Y', strtotime($t->end_date)) ?></td>
                            <td>
                                <?php
                                    $start = strtotime($t->start_date);
                                    $end   = strtotime($t->end_date);

                                    // Calculate day difference (+1 to include both start & end dates)
                                    $days = round(($end - $start) / 86400) + 1;
                                ?>

                                <?= $days ?> days
                            </td>
                            <td><?= $t->estimated_cost ?></td>
                            <td><?= esc($t->job_title ?? '—') ?></td>
                            <td><?= esc($t->grade ?? '—') ?></td>
                            <td>
                                <?php
                                    $status = strtolower($t->status);

                                    // Badge colors based on status
                                    switch ($status) {
                                        case 'rejected':
                                            $badgeClass = 'bg-danger'; // red
                                            break;

                                        case 'draft':
                                            $badgeClass = 'bg-secondary'; // gray
                                            break;

                                        case 'schedule':
                                        case 'scheduled':
                                        case 'completed':
                                            $badgeClass = 'bg-success'; // green
                                            break;

                                        case 'ceo pending':
                                        case 'ceo_pending':
                                        case 'ceopending':
                                            $badgeClass = 'bg-secondary'; 
                                            break;


                                        case 'pending':
                                        default:
                                            $badgeClass = 'bg-warning text-dark'; // yellow
                                            break;
                                    }
                                ?>

                                <span class="badge <?= $badgeClass ?>">
                                    <?= ucfirst($t->status) ?>
                                </span>
                            </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-admin-box>

<!-- JavaScript for Search + DataTables -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    lucide.createIcons();

    // Initialize DataTables with custom search inputs
    const branchTable = $('#branch-breakdown-table').DataTable({
        responsive: true,
        paging: true,
        info: false,
        dom: 'lrtip',
        columnDefs: [{ targets: 3, type: 'date' }]
    });

    const deptTable = $('#dept-breakdown-table').DataTable({
        responsive: true,
        paging: true,
        info: false,
        dom: 'lrtip',
        columnDefs: [{ targets: 3, type: 'date' }]
    });

    const empTable = $('#emp-breakdown-table').DataTable({
        responsive: true,
        paging: true,
        info: false,
        dom: 'lrtip',
        columnDefs: [{ targets: 3, type: 'date' }]
    });

    // Custom search boxes
    $('#branch-search').on('keyup', function () {
        branchTable.search(this.value).draw();
    });

    $('#dept-search').on('keyup', function () {
        deptTable.search(this.value).draw();
    });

    $('#emp-search').on('keyup', function () {
        empTable.search(this.value).draw();
    });

    // Optional: Highlight the group header row (first occurrence of each group)
    [branchTable, deptTable, empTable].forEach(table => {
        table.on('draw', function () {
            table.rows().every(function () {
                const data = this.data();
                if ($(this.node()).find('strong').length) {
                    $(this.node()).addClass('table-primary fw-bold');
                }
            });
        });
    });
});
</script>



<!-- Load Libraries -->
<script src="https://www.gstatic.com/charts/loader.js"></script>
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>

<!-- Load Libraries -->
<script src="https://www.gstatic.com/charts/loader.js"></script>
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>
<script src="https://unpkg.com/tippy.js@6"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
    lucide.createIcons();

</script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Initialize Flatpickr with better config
    const startDatePicker = flatpickr("#start_date", {
        dateFormat: "Y-m-d",
        allowInput: true,
        disableMobile: true,
        onChange: function(selectedDates, dateStr) {
            // Update end date minimum
            endDatePicker.set('minDate', dateStr);
        }
    });

    const endDatePicker = flatpickr("#end_date", {
        dateFormat: "Y-m-d",
        allowInput: true,
        disableMobile: true
    });

    // === Google Charts ===
    google.charts.load('current', {packages: ['corechart', 'bar']});
    google.charts.setOnLoadCallback(drawInitialCharts);

    function drawInitialCharts() {
        drawCharts(
            <?= json_encode($donutData) ?>,
            <?= json_encode($branchChart) ?>,
            <?= json_encode($deptChart) ?>,
            <?= json_encode($employeeChart) ?>
        );
    }

    function drawCharts(donut, branch, dept, emp) {
        // Donut Chart
        new google.visualization.PieChart(document.getElementById('donut_chart'))
            .draw(google.visualization.arrayToDataTable(donut), {
                pieHole: 0.4,
                colors: ['#ffc107','#28a745','#17a2b8','#6c757d','#dc3545'],
                legend: {position: 'right'},
                chartArea: {width: '85%', height: '80%'}
            });

        // Branch Chart
        new google.charts.Bar(document.getElementById('branch_chart'))
            .draw(google.visualization.arrayToDataTable(branch),
                  google.charts.Bar.convertOptions({colors: ['#0d6efd'], legend: {position: 'none'}}));

        // Department Chart
        new google.charts.Bar(document.getElementById('department_chart'))
            .draw(google.visualization.arrayToDataTable(dept),
                  google.charts.Bar.convertOptions({colors: ['#198754'], legend: {position: 'none'}}));

        // Employee Chart
        new google.charts.Bar(document.getElementById('employee_chart'))
            .draw(google.visualization.arrayToDataTable(emp),
                  google.charts.Bar.convertOptions({bars: 'horizontal', colors: ['#6f42c1'], legend: {position: 'none'}}));
    }

    // === FullCalendar ===
    const calendarEl = document.getElementById('fullcalendar');
    if (calendarEl) {
        const calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'dayGridMonth',
            headerToolbar: {
                left: 'prev,next today',
                center: 'title',
                right: 'dayGridMonth,timeGridWeek,listWeek'
            },
            height: '650px',
            events: <?= $calendarEvents ?: '[]' ?>,
            eventClick: function(info) {
                if (info.event.url) {
                    info.jsEvent.preventDefault();
                    window.open(info.event.url, '_blank');
                }
            },
            eventDidMount: function(info) {
                if (info.el && typeof tippy !== 'undefined') {
                    tippy(info.el, {
                        content: `<strong>${info.event.title}</strong>`,
                        allowHTML: true,
                    });
                }
            }
        });
        calendar.render();
    }

    // === Filter Logic ===
    const filterSelect = document.getElementById('filterChart');
    const startDateInput = document.getElementById('start_date');
    const endDateInput = document.getElementById('end_date');
    const applyButton = document.getElementById('applyFilter');
    const periodLabel = document.getElementById('period-label');
    const dateInputsContainer = startDateInput.closest('.d-flex');

    // Initially hide date inputs
    dateInputsContainer.style.display = 'none';

    // Show/hide date inputs based on filter selection
    filterSelect.addEventListener('change', function() {
        if (this.value === 'custom') {
            // Show date inputs for custom range
            dateInputsContainer.style.display = 'flex';
        } else {
            // Hide date inputs and load predefined filter
            dateInputsContainer.style.display = 'none';
            startDateInput.value = '';
            endDateInput.value = '';
            loadChartsWithFilter(this.value);
        }
    });

    // Apply custom date range
    applyButton.addEventListener('click', function() {
        const start = startDateInput.value;
        const end = endDateInput.value;

        if (!start || !end) {
            alert('Please select both start and end dates');
            return;
        }

        if (new Date(start) > new Date(end)) {
            alert('Start date must be before end date');
            return;
        }

        filterSelect.value = 'custom';
        loadChartsWithDates(start, end);
    });

    // Function to load charts with predefined filter (using page reload)
    function loadChartsWithFilter(filter) {
        // Use page reload for predefined filters to keep it simple
        window.location.href = '?filter=' + filter;
    }

    // Function to load charts with custom date range (AJAX)
    function loadChartsWithDates(start, end) {
        const params = new URLSearchParams();
        params.set('start_date', start);
        params.set('end_date', end);

        // Show loading state
        periodLabel.textContent = 'Loading...';

        fetch('<?= site_url("admin/trainings/data") ?>?' + params.toString())
            .then(response => {
                console.log('Response status:', response.status);
                if (!response.ok) {
                    throw new Error('HTTP error! status: ' + response.status);
                }
                return response.json();
            })
            .then(data => {
                console.log('Response data:', data);
                if (data.success) {
                    drawCharts(data.donutData, data.branchChart, data.deptChart, data.employeeChart);
                    periodLabel.textContent = data.periodTitle;
                } else {
                    throw new Error(data.message || 'Unknown error');
                }
            })
            .catch(error => {
                console.error('Error loading charts:', error);
                periodLabel.textContent = 'Error loading data';
                alert('Failed to load chart data: ' + error.message + '\n\nPlease check:\n1. Route is defined correctly\n2. Controller method exists\n3. You have permission to access this resource');
            });
    }

    // Set initial visibility based on current filter
    if (filterSelect.value === 'custom') {
        dateInputsContainer.style.display = 'flex';
    }
});
</script>

<!-- Optional: Nice tooltips on calendar events -->
<script src="https://unpkg.com/tippy.js@6"></script>

<?php $this->endSection() ?>