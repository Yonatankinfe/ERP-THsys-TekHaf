<?php 
use Bonfire\Users\Models\UserModel;
$userModel = new UserModel();
?>

<?php $this->extend('master') ?>
<?php $this->section('main') ?>
<x-page-head>

    <a href="<?= $adminLink ?>" class="back">&larr; <?= lang('Hr.leaveTitle') ?></a>
    <h2><?= ! is_null($department->id ?? null) ? lang('Hr.editDepartment') : lang('Hr.overView') ?></h2> 


</x-page-head>

<!-- Stats Cards -->
    <div class="row row-cols-1 row-cols-md-2 g-4 mb-4">
        <!-- Requests This Week -->
        <div class="col">
            <div class="card h-100 shadow-sm">
                <div class="card-body d-flex align-items-center">
                    <div class="p-3 bg-primary-subtle text-primary rounded-circle me-4">
                        <i data-lucide="calendar-check"></i>
                    </div>
                    <div>
                        <h5 id="requests-week" class="fs-2 text-dark mb-0">--</h5>
                        <h5 class="text-muted mb-1"><?= lang('Hr.requestsThisWeek') ?></h5>
                    </div>
                </div>
            </div>
        </div>
        <!-- Requests This Month -->
        <div class="col">
            <div class="card h-100 shadow-sm">
                <div class="card-body d-flex align-items-center">
                    <div class="p-3 bg-success-subtle text-success rounded-circle me-4">
                        <i data-lucide="file-text"></i>
                    </div>
                    <div>
                        <h5 id="requests-month" class="fs-2 text-dark mb-0">--</h5>
                        <h5 class="text-muted mb-1"><?= lang('Hr.requestsThisMonth') ?></h5>
                    </div>
                </div>
            </div>
        </div>
        <!-- Pending Requests -->
        <div class="col">
            <div class="card h-100 shadow-sm">
                <div class="card-body d-flex align-items-center">
                    <div class="p-3 bg-warning-subtle text-warning rounded-circle me-4">
                        <i data-lucide="clock"></i>
                    </div>
                    <div>
                        <h5 id="pending-requests" class="fs-2 text-dark mb-0">--</h5>
                        <h5 class="text-muted mb-1"><?= lang('Hr.pendingRequests') ?></h5>
                    </div>
                </div>
            </div>
        </div>
        <!-- On Leave Today -->
        <div class="col">
            <div class="card h-100 shadow-sm">
                <div class="card-body d-flex align-items-center">
                    <div class="p-3 bg-danger-subtle text-danger rounded-circle me-4">
                        <i data-lucide="info"></i>
                    </div>
                    <div>
                        <h5 id="on-leave-today" class="fs-2 text-dark mb-0">--</h5>
                        <h5 class="text-muted mb-1"><?= lang('Hr.onLeaveToday') ?></h5>
                    </div>
                </div>
            </div>
        </div>
    </div>

        <!-- Charts -->
        <div class="row row-cols-1 row-cols-lg-2 g-4 mb-4">
            <div class="col">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <h3 class="card-title h5 fw-bold text-dark"><?= lang('Hr.leaveTypesDistribution') ?></h3>
                        <div id="piechart" class="w-100" style="height: 320px;"></div>
                    </div>
                </div>
            </div>


            <div class="col">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <h3 class="card-title h5 fw-bold text-dark"><?= lang('Hr.monthlyRequestTrends') ?></h3>
                    <div id="barchart_div" class="w-100" style="height: 320px;"></div>
                </div>
            </div>

            <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
            <script type="text/javascript">
                google.charts.load('current', {'packages':['corechart']});
                google.charts.setOnLoadCallback(drawChart);

                function drawChart() {
                    var data = google.visualization.arrayToDataTable([
                        ['Month', 'Requests'],
                        <?php if (isset($monthlyCounts) && is_array($monthlyCounts)): ?>
                            <?php foreach ($monthlyCounts as $row): ?>
                                ['<?= esc(date('M', strtotime($row->month . '-01'))) ?>', <?= (int)$row->count ?>],
                            <?php endforeach; ?>
                        <?php endif; ?>
                    ]);

                    var options = {
                        title: '',
                        chartArea: {width: '80%'},
                        hAxis: {
                            title: '',
                            slantedText: true,
                            slantedTextAngle: 45
                        },
                        vAxis: {
                            title: '',
                            minValue: 0
                        },
                        legend: {position: 'none'}
                    };

                    var chart = new google.visualization.BarChart(document.getElementById('barchart_div'));
                    chart.draw(data, options);
                }
            </script>
        </div>
    </div>
            
<x-admin-box>
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center mb-3">
        <div class="d-flex align-items-center mt-3 mt-sm-0 gap-3">
            <div class="d-flex align-items-center">
                <span class="rounded-circle-2 me-2 on-leave-circle-2"></span>
                <?= lang('Hr.onLeave') ?>
            </div>
            <div class="d-flex align-items-center">
                <span class="rounded-circle-2 me-2 pending-circle-2"></span>
                <?= lang('Hr.pending') ?>
            </div>
        </div>
    </div>
    <div id='calendar'></div>
    <style>
    /* ===== CUSTOM CALENDAR STYLES ===== */

    /* Remove background fill for background events */
    .fc-bg-event,
    .fc-event.fc-event-background {
        background-color: transparent !important;
        opacity: 1 !important;
        border: none !important;
    }

    /* Dot colors */
    .fc-event.pending-request .fc-event-dot {
        background-color: #ffc107 !important; /* Warning: yellow */
    }
    .fc-event.on-leave-request .fc-event-dot {
        background-color: #dc3545 !important; /* Danger: red */
    }

    /* Legend circle styles */
    .rounded-circle-2 {
        display: inline-block;
        width: 12px; /* Adjust size as needed */
        height: 12px;
    }
    .on-leave-circle-2 {
        background-color: #dc3545; /* Matches on-leave dot */
    }
    .pending-circle-2 {
        background-color: #ffc107; /* Matches pending dot */
    }
    </style>
</x-admin-box>


 <x-admin-box>
    <!-- Including Flatpickr CSS and JS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    
    <ul class="nav nav-underline mb-4 p-2" id="leaveTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active text-dark fw-semibold" id="general-tab" data-bs-toggle="tab" 
                data-bs-target="#general-pane" type="button" role="tab" aria-controls="general-pane" aria-selected="true">
                <i data-lucide="users" class="me-1 text-secondary" style="width:16px;"></i> General
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link text-secondary fw-medium" id="on-leave-tab" data-bs-toggle="tab" 
                data-bs-target="#on-leave-pane" type="button" role="tab" aria-controls="on-leave-pane" aria-selected="false">
                <i data-lucide="user-check" class="me-1 text-muted" style="width:16px;"></i> <?= lang('Hr.onLeave') ?>
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link text-secondary fw-medium" id="pending-tab" data-bs-toggle="tab" 
                data-bs-target="#pending-pane" type="button" role="tab" aria-controls="pending-pane" aria-selected="false">
                <i data-lucide="clock" class="me-1 text-muted" style="width:16px;"></i> <?= lang('Hr.pendingRequests') ?>
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link text-secondary fw-medium" id="leave-plan-tab" data-bs-toggle="tab" 
                data-bs-target="#leave-plan-pane" type="button" role="tab" aria-controls="leave-plan-pane" aria-selected="false">
                <i data-lucide="briefcase" class="me-1 text-muted" style="width:16px;"></i> <?= lang('Hr.leavePlan') ?>
            </button>
        </li>
    </ul>

    <!-- Tab Content -->
    <div class="tab-content" id="leaveTabsContent">

        <!-- General Tab (Approved + Pending) -->
        <div class="tab-pane fade show active" id="general-pane" role="tabpanel" aria-labelledby="general-tab" tabindex="0">
            <div class="col-md-16 pt-3 pb-3">
                <div class="position-relative">
                    <div class="d-flex justify-content-end">
                        <div class="position-relative w-100 w-sm-50 w-lg-40">
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="fas fa-search text-muted"></i></span>
                                <input type="search" id="general-search-filter" class="form-control border-start-0" placeholder="Search leaves...">
                                <button id="general-filter-toggle-button" class="btn btn-light border" type="button" aria-label="Additional Filters">
                                    <i class="fas fa-sliders-h"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div id="general-filter-panel" class="d-none position-absolute top-100 end-0 w-100 w-md-75 w-lg-50 mt-2" style="z-index: 10;">
                        <div class="card shadow-lg">
                            <div class="card-body p-4">
                                <h5 class="card-title mb-3"><?= lang('Hr.filterOptions') ?></h5>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="general-leave-type-filter" class="form-label"><?= lang('Hr.leaveType') ?></label>
                                        <select id="general-leave-type-filter" class="form-select">
                                            <option value="">All Types</option>
                                            <?php foreach ($leaveTypes as $id => $name) : ?>
                                                <option value="<?= esc($name) ?>"><?= esc($name) ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                   
                                    <div class="col-md-6">
                                        <label for="general-start-date-filter" class="form-label"><?= lang('Hr.startDate') ?></label>
                                        <input type="text" id="general-start-date-filter" class="form-control flatpickr" placeholder="Select start date">
                                    </div>
                                    <div class="col-md-6">
                                        <label for="general-end-date-filter" class="form-label"><?= lang('Hr.endDate') ?></label>
                                        <input type="text" id="general-end-date-filter" class="form-control flatpickr" placeholder="Select end date">
                                    </div>
                                </div>
                                <div class="d-flex justify-content-end gap-2 pt-4">
                                    <button id="general-clear-filters-button" class="btn btn-light rounded-pill"><?= lang('Hr.clearFilters') ?></button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-borderless table-hover align-middle" id="general-table">
                    <thead>
                        <tr>
                            <th class="px-4 py-3"><?= lang('Hr.employee') ?></th>
                            <th class="px-4 py-3"><?= lang('Hr.leaveType') ?></th>
                            <th class="px-4 py-3"><?= lang('Hr.startDate') ?></th>
                            <th class="px-4 py-3"><?= lang('Hr.endDate') ?></th>
                            <th class="px-4 py-3"><?= lang('Hr.status') ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($leaves as $leave) : ?>
                            <?php if (in_array($leave->status, ['approved', 'pending'])) : ?>
                                <?php
                                $employeeName = $employees[$leave->employee_id] ?? 'N/A';
                                $leaveTypeName = $leaveTypes[$leave->leave_type_id] ?? 'N/A';
                                $statusBadge = $leave->status === 'approved' ? 'bg-success-subtle text-success-emphasis' : 'bg-warning-subtle text-warning-emphasis';
                                $statusText = ucfirst($leave->status);
                                ?>
                                <tr>
                                    <td class="px-4 py-2">
                                        <div class="fw-medium"><?= esc($employeeName) ?></div>
                                        <div class="small text-muted">
                                            <?php if(!empty($leave->phone_number)): ?>
                                                <?= esc('+251 '.$leave->phone_number ?? '') ?>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                    <td class="px-4 py-2">
                                        <div class="fw-medium"><?= esc($leaveTypeName) ?></div>
                                    </td>
                                    <td class="px-4 py-2">
                                        <div class="fw-medium"><?= date('M j, Y', strtotime($leave->start_date)) ?></div>
                                    </td>
                                    <td class="px-4 py-2">
                                        <div class="fw-medium"><?= date('M j, Y', strtotime($leave->end_date)) ?></div>
                                    </td>
                                    <td class="px-4 py-2">
                                        <span class="badge <?= $statusBadge ?> rounded-pill"><?= $statusText ?></span>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- On Leave Tab (Approved Only) -->
        <div class="tab-pane fade" id="on-leave-pane" role="tabpanel" aria-labelledby="on-leave-tab" tabindex="0">
            <div class="col-md-16 pt-3 pb-3">
                <div class="position-relative">
                    <div class="d-flex justify-content-end">
                        <div class="position-relative w-100 w-sm-50 w-lg-40">
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="fas fa-search text-muted"></i></span>
                                <input type="search" id="on-leave-search-filter" class="form-control border-start-0" placeholder="Search on leave...">
                                <button id="on-leave-filter-toggle-button" class="btn btn-light border" type="button" aria-label="Additional Filters">
                                    <i class="fas fa-sliders-h"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div id="on-leave-filter-panel" class="d-none position-absolute top-100 end-0 w-100 w-md-75 w-lg-50 mt-2" style="z-index: 10;">
                        <div class="card shadow-lg">
                            <div class="card-body p-4">
                                <h5 class="card-title mb-3"><?= lang('Hr.filterOptions') ?></h5>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="on-leave-type-filter" class="form-label"><?= lang('Hr.leaveType') ?></label>
                                        <select id="on-leave-type-filter" class="form-select">
                                            <option value=""><?= lang('Hr.allTypes') ?></option>
                                            <?php foreach ($leaveTypes as $id => $name) : ?>
                                                <option value="<?= esc($name) ?>"><?= esc($name) ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <label for="on-leave-start-date-filter" class="form-label"><?= lang('Hr.startDate') ?></label>
                                        <input type="text" id="on-leave-start-date-filter" class="form-control flatpickr" placeholder="Select start date">
                                    </div>
                                    <div class="col-md-6">
                                        <label for="on-leave-end-date-filter" class="form-label"><?= lang('Hr.endDate') ?></label>
                                        <input type="text" id="on-leave-end-date-filter" class="form-control flatpickr" placeholder="Select end date">
                                    </div>
                                </div>
                                <div class="d-flex justify-content-end gap-2 pt-4">
                                    <button id="on-leave-clear-filters-button" class="btn btn-light rounded-pill"><?= lang('Hr.clearFilters') ?></button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-borderless table-hover align-middle" id="on-leave-table">
                    <thead>
                        <tr>
                            <th class="px-4 py-3"><?= lang('Hr.employee') ?></th>
                            <th class="px-4 py-3"><?= lang('Hr.leaveType') ?></th>
                            <th class="px-4 py-3"><?= lang('Hr.startDate') ?></th>
                            <th class="px-4 py-3"><?= lang('Hr.endDate') ?></th>
                            <th class="px-4 py-3"><?= lang('Hr.status') ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($leavesForChart as $leave) : ?>
                            <?php if ($leave->status === 'approved') : ?>
                                <?php
                                $employeeName = $employees[$leave->employee_id] ?? 'N/A';
                                $leaveTypeName = $leaveTypes[$leave->leave_type_id] ?? 'N/A';
                                $statusBadge = 'bg-success-subtle text-success-emphasis';
                                $statusText = 'Approved';
                                ?>
                                <tr>
                                    <td class="px-4 py-2">
                                        <div class="fw-medium"><?= esc($employeeName) ?></div>
                                        <div class="small text-muted">
                                            <?php if(!empty($leave->phone_number)): ?>
                                                <?= esc('+251 '.$leave->phone_number ?? '') ?>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                    <td class="px-4 py-2">
                                        <div class="fw-medium"><?= esc($leaveTypeName) ?></div>
                                    </td>
                                    <td class="px-4 py-2">
                                        <div class="fw-medium"><?= date('M j, Y', strtotime($leave->start_date)) ?></div>
                                    </td>
                                    <td class="px-4 py-2">
                                        <div class="fw-medium"><?= date('M j, Y', strtotime($leave->end_date)) ?></div>
                                    </td>
                                    <td class="px-4 py-2">
                                        <span class="badge <?= $statusBadge ?> rounded-pill"><?= $statusText ?></span>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pending Requests Tab (Pending Only) -->
        <div class="tab-pane fade" id="pending-pane" role="tabpanel" aria-labelledby="pending-tab" tabindex="0">
            <div class="col-md-16 pt-3 pb-3">
                <div class="position-relative">
                    <div class="d-flex justify-content-end">
                        <div class="position-relative w-100 w-sm-50 w-lg-40">
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="fas fa-search text-muted"></i></span>
                                <input type="search" id="pending-search-filter" class="form-control border-start-0" placeholder="Search pending requests...">
                                <button id="pending-filter-toggle-button" class="btn btn-light border" type="button" aria-label="Additional Filters">
                                    <i class="fas fa-sliders-h"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div id="pending-filter-panel" class="d-none position-absolute top-100 end-0 w-100 w-md-75 w-lg-50 mt-2" style="z-index: 10;">
                        <div class="card shadow-lg">
                            <div class="card-body p-4">
                                <h5 class="card-title mb-3"><?= lang('Hr.filterOptions') ?></h5>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="pending-leave-type-filter" class="form-label"><?= lang('Hr.leaveType') ?></label>
                                        <select id="pending-leave-type-filter" class="form-select">
                                            <option value=""><?= lang('Hr.allTypes') ?></option>
                                            <?php foreach ($leaveTypes as $id => $name) : ?>
                                                <option value="<?= esc($name) ?>"><?= esc($name) ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <label for="pending-start-date-filter" class="form-label"><?= lang('Hr.startDate') ?></label>
                                        <input type="text" id="pending-start-date-filter" class="form-control flatpickr" placeholder="Select start date">
                                    </div>
                                    <div class="col-md-6">
                                        <label for="pending-end-date-filter" class="form-label"><?= lang('Hr.endDate') ?></label>
                                        <input type="text" id="pending-end-date-filter" class="form-control flatpickr" placeholder="Select end date">
                                    </div>
                                </div>
                                <div class="d-flex justify-content-end gap-2 pt-4">
                                    <button id="pending-clear-filters-button" class="btn btn-light rounded-pill"><?= lang('Hr.clearFilters') ?></button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-borderless table-hover align-middle" id="pending-table">
                    <thead>
                        <tr>
                            <th class="px-4 py-3"><?= lang('Hr.employee') ?></th>
                            <th class="px-4 py-3"><?= lang('Hr.leaveType') ?></th>
                            <th class="px-4 py-3"><?= lang('Hr.startDate') ?></th>
                            <th class="px-4 py-3"><?= lang('Hr.endDate') ?></th>
                            <th class="px-4 py-3"><?= lang('Hr.status') ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($leaves as $leave) : ?>
                            <?php if ($leave->status === 'pending') : ?>
                                <?php
                                $employeeName = $employees[$leave->employee_id] ?? 'N/A';
                                $leaveTypeName = $leaveTypes[$leave->leave_type_id] ?? 'N/A';
                                $statusBadge = 'bg-warning-subtle text-warning-emphasis';
                                $statusText = 'Pending';
                                ?>
                                <tr>
                                    <td class="px-4 py-2">
                                        <div class="fw-medium"><?= esc($employeeName) ?></div>
                                        <div class="small text-muted">
                                            <?php if(!empty($leave->phone_number)): ?>
                                                <?= esc('+251 '.$leave->phone_number ?? '') ?>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                    <td class="px-4 py-2">
                                        <div class="fw-medium"><?= esc($leaveTypeName) ?></div>
                                    </td>
                                    <td class="px-4 py-2">
                                        <div class="fw-medium"><?= date('M j, Y', strtotime($leave->start_date)) ?></div>
                                    </td>
                                    <td class="px-4 py-2">
                                        <div class="fw-medium"><?= date('M j, Y', strtotime($leave->end_date)) ?></div>
                                    </td>
                                    <td class="px-4 py-2">
                                        <span class="badge <?= $statusBadge ?> rounded-pill"><?= $statusText ?></span>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <!-- Leave Plan Tab -->
       <!-- Leave Plan Tab -->
        <div class="tab-pane fade" id="leave-plan-pane" role="tabpanel" aria-labelledby="leave-plan-tab" tabindex="0">
            <div class="col-md-16 pt-3 pb-3">
                <div class="position-relative">
                    <div class="d-flex justify-content-end">
                        <div class="position-relative w-100 w-sm-50 w-lg-40">
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="fas fa-search text-muted"></i></span>
                                <input type="search" id="leave-plan-search-filter" class="form-control border-start-0" placeholder="Search leave plans...">
                                <button id="leave-plan-filter-toggle-button" class="btn btn-light border" type="button" aria-label="Additional Filters">
                                    <i class="fas fa-sliders-h"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div id="leave-plan-filter-panel" class="d-none position-absolute top-100 end-0 w-100 w-md-75 w-lg-50 mt-2" style="z-index: 10;">
                        <div class="card shadow-lg">
                            <div class="card-body p-4">
                                <h5 class="card-title mb-3"><?= lang('Hr.filterOptions') ?></h5>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="leave-plan-start-date-filter" class="form-label"><?= lang('Hr.startDate') ?></label>
                                        <input type="text" id="leave-plan-start-date-filter" class="form-control flatpickr" placeholder="Select start date">
                                    </div>
                                    <div class="col-md-6">
                                        <label for="leave-plan-end-date-filter" class="form-label"><?= lang('Hr.endDate') ?></label>
                                        <input type="text" id="leave-plan-end-date-filter" class="form-control flatpickr" placeholder="Select end date">
                                    </div>
                                </div>
                                <div class="d-flex justify-content-end gap-2 pt-4">
                                    <button id="leave-plan-clear-filters-button" class="btn btn-light rounded-pill"><?= lang('Hr.clearFilters') ?></button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-borderless table-hover align-middle" id="leave-plan-table">
                    <thead>
                        <tr>
                            <th class="px-4 py-3"><?= lang('Hr.employee') ?></th>
                            <th class="px-4 py-3"><?= lang('Hr.startDate') ?></th>
                            <th class="px-4 py-3"><?= lang('Hr.endDate') ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Create a map of leave plans by ID for easier lookup
                        $planMap = [];
                        foreach ($plan as $p) {
                            $planMap[$p->id] = $p;
                        }
                        ?>
                        <?php foreach ($planDates as $date) : ?>
                            <?php
                            // Get the corresponding leave plan
                            $leavePlan = $planMap[$date->plan_id] ?? null;
                            if ($leavePlan && isset($leavePlan->employee_id)) {
                                $employeeName = $employees[$leavePlan->employee_id] ?? 'N/A';

                                // === NEW: Calculate days until leave plan starts ===
                                $startDateObj = new DateTime($date->start_date);
                                $todayObj     = new DateTime('today');           // ignores time, only date
                                $interval     = $todayObj->diff($startDateObj);
                                $daysAhead    = (int) $interval->days;

                                // Highlight row in red if the leave plan starts within the next 10 days
                                $rowClass = ($startDateObj > $todayObj && $daysAhead <= 10) ? 'table-danger' : '';
                                ?>
                                <tr class="<?= $rowClass ?>">
                                    <td class="px-4 py-2">
                                        <div class="fw-medium"><?= esc($employeeName) ?></div>
                                    </td>
                                    <td class="px-4 py-2">
                                        <div class="fw-medium"><?= date('M j, Y', strtotime($date->start_date)) ?></div>
                                    </td>
                                    <td class="px-4 py-2">
                                        <div class="fw-medium"><?= date('M j, Y', strtotime($date->end_date)) ?></div>
                                    </td>
                                </tr>
                            <?php } ?>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
            
        </div>
    </div>

    <script>
        $(document).ready(function() {
            // --- Initialize Flatpickr for date pickers ---
            flatpickr(".flatpickr", {
                dateFormat: "M j, Y",
                allowInput: true
            });

            // --- DataTable Initialization for General Table ---
            const generalTable = $('#general-table').DataTable({
                "searching": true,
                "dom": 'lrtip',
                "responsive": true,
                "autoWidth": false,
                "pageLength": 10,
                "columnDefs": [{
                    "orderable": false,
                    "targets": 4
                }]
            });

            // --- DataTable Initialization for On Leave Table ---
            const onLeaveTable = $('#on-leave-table').DataTable({
                "searching": true,
                "dom": 'lrtip',
                "responsive": true,
                "autoWidth": false,
                "pageLength": 10,
                "columnDefs": [{
                    "orderable": false,
                    "targets": 4
                }]
            });

            // --- DataTable Initialization for Pending Table ---
            const pendingTable = $('#pending-table').DataTable({
                "searching": true,
                "dom": 'lrtip',
                "responsive": true,
                "autoWidth": false,
                "pageLength": 10,
                "columnDefs": [{
                    "orderable": false,
                    "targets": 4
                }]
            });
            // --- DataTable Initialization for Leave Plan Table ---
            const leavePlanTable = $('#leave-plan-table').DataTable({
                "searching": true,
                "dom": 'lrtip',
                "responsive": true,
                "autoWidth": false,
                "pageLength": 10
            });

            // --- Get references to General DOM elements ---
            const generalFilterToggleButton = $('#general-filter-toggle-button');
            const generalFilterPanel = $('#general-filter-panel');
            const generalClearButton = $('#general-clear-filters-button');
            const generalStartDateFilter = $('#general-start-date-filter');
            const generalEndDateFilter = $('#general-end-date-filter');

            // --- Get references to On Leave DOM elements ---
            const onLeaveFilterToggleButton = $('#on-leave-filter-toggle-button');
            const onLeaveFilterPanel = $('#on-leave-filter-panel');
            const onLeaveClearButton = $('#on-leave-clear-filters-button');
            const onLeaveStartDateFilter = $('#on-leave-start-date-filter');
            const onLeaveEndDateFilter = $('#on-leave-end-date-filter');

            // --- Get references to Pending DOM elements ---
            const pendingFilterToggleButton = $('#pending-filter-toggle-button');
            const pendingFilterPanel = $('#pending-filter-panel');
            const pendingClearButton = $('#pending-clear-filters-button');
            const pendingStartDateFilter = $('#pending-start-date-filter');
            const pendingEndDateFilter = $('#pending-end-date-filter');


            // --- Get references to Leave Plan DOM elements ---
            const leavePlanFilterToggleButton = $('#leave-plan-filter-toggle-button');
            const leavePlanFilterPanel = $('#leave-plan-filter-panel');
            const leavePlanClearButton = $('#leave-plan-clear-filters-button');
            const leavePlanStartDateFilter = $('#leave-plan-start-date-filter');
            const leavePlanEndDateFilter = $('#leave-plan-end-date-filter');
            const leavePlanDepartmentFilter = $('#leave-plan-department-filter');

            // --- Real-time search for General ---
            $('#general-search-filter').on('keyup', function() {
                generalTable.search(this.value).draw();
            });

            // --- Real-time search for On Leave ---
            $('#on-leave-search-filter').on('keyup', function() {
                onLeaveTable.search(this.value).draw();
            });

            // --- Real-time search for Pending ---
            $('#pending-search-filter').on('keyup', function() {
                pendingTable.search(this.value).draw();
            });

            // --- Custom Filter Logic for General ---
            $('#general-leave-type-filter').on('change', function() {
                generalTable.column(1).search(this.value).draw();
            });

            // --- Real-time search for Leave Plan ---
            $('#leave-plan-search-filter').on('keyup', function() {
                leavePlanTable.search(this.value).draw();
            });

            

            // --- Date Filter Logic for General ---
            $.fn.dataTable.ext.search.push(
                function(settings, data, dataIndex) {
                    if (settings.nTable.id !== 'general-table') return true;
                    const startDate = generalStartDateFilter.val();
                    const endDate = generalEndDateFilter.val();
                    const rowStartDate = data[2];
                    const rowEndDate = data[3];

                    const parseDate = (dateStr) => {
                        return new Date(dateStr);
                    };

                    if (!startDate && !endDate) return true;

                    const rowStart = parseDate(rowStartDate);
                    const rowEnd = parseDate(rowEndDate);
                    const filterStart = startDate ? parseDate(startDate) : null;
                    const filterEnd = endDate ? parseDate(endDate) : null;

                    if (filterStart && rowStart < filterStart) return false;
                    if (filterEnd && rowEnd > filterEnd) return false;

                    return true;
                }
            );

            generalStartDateFilter.on('change', function() {
                generalTable.draw();
            });

            generalEndDateFilter.on('change', function() {
                generalTable.draw();
            });

            // --- Custom Filter Logic for On Leave ---
            $('#on-leave-type-filter').on('change', function() {
                onLeaveTable.column(1).search(this.value).draw();
            });

           

            // --- Date Filter Logic for On Leave ---
            $.fn.dataTable.ext.search.push(
                function(settings, data, dataIndex) {
                    if (settings.nTable.id !== 'on-leave-table') return true;
                    const startDate = onLeaveStartDateFilter.val();
                    const endDate = onLeaveEndDateFilter.val();
                    const rowStartDate = data[2];
                    const rowEndDate = data[3];

                    const parseDate = (dateStr) => {
                        return new Date(dateStr);
                    };

                    if (!startDate && !endDate) return true;

                    const rowStart = parseDate(rowStartDate);
                    const rowEnd = parseDate(rowEndDate);
                    const filterStart = startDate ? parseDate(startDate) : null;
                    const filterEnd = endDate ? parseDate(endDate) : null;

                    if (filterStart && rowStart < filterStart) return false;
                    if (filterEnd && rowEnd > filterEnd) return false;

                    return true;
                }
            );

            onLeaveStartDateFilter.on('change', function() {
                onLeaveTable.draw();
            });

            onLeaveEndDateFilter.on('change', function() {
                onLeaveTable.draw();
            });

            // --- Custom Filter Logic for Pending ---
            $('#pending-leave-type-filter').on('change', function() {
                pendingTable.column(1).search(this.value).draw();
            });

           

            // --- Date Filter Logic for Pending ---
            $.fn.dataTable.ext.search.push(
                function(settings, data, dataIndex) {
                    if (settings.nTable.id !== 'pending-table') return true;
                    const startDate = pendingStartDateFilter.val();
                    const endDate = pendingEndDateFilter.val();
                    const rowStartDate = data[2];
                    const rowEndDate = data[3];

                    const parseDate = (dateStr) => {
                        return new Date(dateStr);
                    };

                    if (!startDate && !endDate) return true;

                    const rowStart = parseDate(rowStartDate);
                    const rowEnd = parseDate(rowEndDate);
                    const filterStart = startDate ? parseDate(startDate) : null;
                    const filterEnd = endDate ? parseDate(endDate) : null;

                    if (filterStart && rowStart < filterStart) return false;
                    if (filterEnd && rowEnd > filterEnd) return false;

                    return true;
                }
            );

            pendingStartDateFilter.on('change', function() {
                pendingTable.draw();
            });

            pendingEndDateFilter.on('change', function() {
                pendingTable.draw();
            });


            // --- Custom Filter Logic for Leave Plan ---
            $('#leave-plan-department-filter').on('change', function() {
                leavePlanTable.column(1).search(this.value).draw();
            });

            // --- Date Filter Logic for Leave Plan ---
            $.fn.dataTable.ext.search.push(
                function(settings, data, dataIndex) {
                    if (settings.nTable.id !== 'leave-plan-table') return true;
                    const startDate = leavePlanStartDateFilter.val();
                    const endDate = leavePlanEndDateFilter.val();
                    const rowStartDate = data[1];
                    const rowEndDate = data[2];

                    const parseDate = (dateStr) => {
                        return new Date(dateStr);
                    };

                    if (!startDate && !endDate) return true;

                    const rowStart = parseDate(rowStartDate);
                    const rowEnd = parseDate(rowEndDate);
                    const filterStart = startDate ? parseDate(startDate) : null;
                    const filterEnd = endDate ? parseDate(endDate) : null;

                    if (filterStart && rowStart < filterStart) return false;
                    if (filterEnd && rowEnd > filterEnd) return false;

                    return true;
                }
            );

            leavePlanStartDateFilter.on('change', function() {
                leavePlanTable.draw();
            });

            leavePlanEndDateFilter.on('change', function() {
                leavePlanTable.draw();
            });


            // --- Function to toggle filter panels ---
            const toggleFilterPanel = (panel) => {
                panel.toggleClass('d-none');
            };

            // --- Event Listeners for General Filter Panel ---
            generalFilterToggleButton.on('click', function(event) {
                event.stopPropagation();
                toggleFilterPanel(generalFilterPanel);
            });

            // --- Event Listeners for On Leave Filter Panel ---
            onLeaveFilterToggleButton.on('click', function(event) {
                event.stopPropagation();
                toggleFilterPanel(onLeaveFilterPanel);
            });

            // --- Event Listeners for Pending Filter Panel ---
            pendingFilterToggleButton.on('click', function(event) {
                event.stopPropagation();
                toggleFilterPanel(pendingFilterPanel);
            });

            // --- Event Listeners for Leave Plan Filter Panel ---
            leavePlanFilterToggleButton.on('click', function(event) {
                event.stopPropagation();
                toggleFilterPanel(leavePlanFilterPanel);
            });

            // --- Clear all filters for General ---
            generalClearButton.on('click', function() {
                $('#general-search-filter').val('');
                $('#general-leave-type-filter').val('');
                $('#general-start-date-filter').val('');
                $('#general-end-date-filter').val('');
                generalTable.search('').columns().search('').draw();
                toggleFilterPanel(generalFilterPanel);
            });

            // --- Clear all filters for On Leave ---
            onLeaveClearButton.on('click', function() {
                $('#on-leave-search-filter').val('');
                $('#on-leave-type-filter').val('');
                $('#on-leave-start-date-filter').val('');
                $('#on-leave-end-date-filter').val('');
                onLeaveTable.search('').columns().search('').draw();
                toggleFilterPanel(onLeaveFilterPanel);
            });

            // --- Clear all filters for Pending ---
            pendingClearButton.on('click', function() {
                $('#pending-search-filter').val('');
                $('#pending-leave-type-filter').val('');
                $('#pending-start-date-filter').val('');
                $('#pending-end-date-filter').val('');
                pendingTable.search('').columns().search('').draw();
                toggleFilterPanel(pendingFilterPanel);
            });

              // --- Clear all filters for Leave Plan ---
              leavePlanClearButton.on('click', function() {
                $('#leave-plan-search-filter').val('');
                $('#leave-plan-department-filter').val('');
                $('#leave-plan-start-date-filter').val('');
                $('#leave-plan-end-date-filter').val('');
                leavePlanTable.search('').columns().search('').draw();
                toggleFilterPanel(leavePlanFilterPanel);
            });

            // --- Close filter panels when clicking outside ---
            $(window).on('click', function(event) {
                // General Panel
                const isClickInsideGeneralPanel = generalFilterPanel.is(event.target) || generalFilterPanel.has(event.target).length > 0;
                const isClickOnGeneralToggleButton = generalFilterToggleButton.is(event.target) || generalFilterToggleButton.has(event.target).length > 0;
                if (!generalFilterPanel.hasClass('d-none') && !isClickInsideGeneralPanel && !isClickOnGeneralToggleButton) {
                    toggleFilterPanel(generalFilterPanel);
                }
                // On Leave Panel
                const isClickInsideOnLeavePanel = onLeaveFilterPanel.is(event.target) || onLeaveFilterPanel.has(event.target).length > 0;
                const isClickOnOnLeaveToggleButton = onLeaveFilterToggleButton.is(event.target) || onLeaveFilterToggleButton.has(event.target).length > 0;
                if (!onLeaveFilterPanel.hasClass('d-none') && !isClickInsideOnLeavePanel && !isClickOnOnLeaveToggleButton) {
                    toggleFilterPanel(onLeaveFilterPanel);
                }
                // Pending Panel
                const isClickInsidePendingPanel = pendingFilterPanel.is(event.target) || pendingFilterPanel.has(event.target).length > 0;
                const isClickOnPendingToggleButton = pendingFilterToggleButton.is(event.target) || pendingFilterToggleButton.has(event.target).length > 0;
                if (!pendingFilterPanel.hasClass('d-none') && !isClickInsidePendingPanel && !isClickOnPendingToggleButton) {
                    toggleFilterPanel(pendingFilterPanel);
                }

                 // Leave Plan Panel
                 const isClickInsideLeavePlanPanel = leavePlanFilterPanel.is(event.target) || leavePlanFilterPanel.has(event.target).length > 0;
                const isClickOnLeavePlanToggleButton = leavePlanFilterToggleButton.is(event.target) || leavePlanFilterToggleButton.has(event.target).length > 0;
                if (!leavePlanFilterPanel.hasClass('d-none') && !isClickInsideLeavePlanPanel && !isClickOnLeavePlanToggleButton) {
                    toggleFilterPanel(leavePlanFilterPanel);
                }
            });
        });
    </script>
</x-admin-box>


        <!-- Google Charts Loader -->
        <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
        <!-- FullCalendar JS -->
        <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.js"></script>
        <!-- Bootstrap JS -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0Yz6Y3H130s9x1MUv8mGZm81iYxZ8m3" crossorigin="anonymous"></script>
        <!-- Day.js + Plugins -->
        <script src="https://cdn.jsdelivr.net/npm/dayjs@1/dayjs.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/dayjs@1/plugin/utc.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/dayjs@1/plugin/timezone.js"></script>
    
    <script type="text/javascript">
      google.charts.load('current', {'packages':['corechart']});
      google.charts.setOnLoadCallback(drawChart);

      function drawChart() {

        var data = google.visualization.arrayToDataTable([
          ['leave type name', 'Number of Leaves'],
            <?php foreach ($leaveCounts as $item): ?>
                ['<?= esc($item->name) ?>', <?= esc($item->count) ?>],
            <?php endforeach; ?>
        ]);

        var options = {
          title: '',
          colors: ['#0d6efd', '#198754', '#ffc107', '#6f42c1', '#dc3545', '#17a2b8'],
        };

        var chart = new google.visualization.PieChart(document.getElementById('piechart'));
        options.pieHole = 0.4;


    

        chart.draw(data, options);
      }
    </script>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
        dayjs.extend(dayjs_plugin_utc);
        dayjs.extend(dayjs_plugin_timezone);

        // --- DYNAMIC DATA FROM CONTROLLER ---
        const employees = <?= json_encode($employees) ?>;
        const leaveTypes =  <?= json_encode($leaveTypes)  ?>;
        var leavesForChart = <?= json_encode($leavesForChart) ?>;   
        const leaves = <?= json_encode(array_map(function($leave) {
            return [
                'employee_id' => $leave->employee_id,
                'start_date' => $leave->start_date,
                'end_date' => $leave->end_date,
                'status' => $leave->status,
                'leave_type_id' => $leave->leave_type_id
            ];
        }, $leaves,$leavesForChart)) ?>;

            // --- DATA PROCESSING & STATS CARDS ---
            function updateStats() {
                const today = dayjs().tz("Etc/UTC");
                const startOfWeek = today.startOf('week');
                const endOfWeek = today.endOf('week');
                const startOfMonth = today.startOf('month');
                const endOfMonth = today.endOf('month');

                let requestsWeek = 0;
                let requestsMonth = 0;
                let pendingRequests = 0;
                let onLeaveToday = 0;

                leaves.forEach(leave => {
                    const startDate = dayjs(leave.start_date).tz("Etc/UTC");
                    if (startDate.isAfter(startOfWeek) && startDate.isBefore(endOfWeek)) {
                        requestsWeek++;
                    }
                    if (startDate.isAfter(startOfMonth) && startDate.isBefore(endOfMonth)) {
                        requestsMonth++;
                    }
                    if (leave.status === 'pending') {
                        pendingRequests++;
                    }
                    const endDate = dayjs(leave.end_date).tz("Etc/UTC");
                    if (leave.status === 'approved' && today.isAfter(startDate.subtract(1, 'day')) && today.isBefore(endDate.add(1, 'day'))) {
                        onLeaveToday++;
                    }
                });

                document.getElementById('requests-week').textContent = requestsWeek;
                document.getElementById('requests-month').textContent = requestsMonth;
                document.getElementById('pending-requests').textContent = pendingRequests;
                document.getElementById('on-leave-today').textContent = onLeaveToday;
            }

            updateStats();



           // --- FULLCALENDAR ---
            const calendarEl = document.getElementById('calendar');
            const calendarEvents = leaves.map(leave => {
                const endDate = dayjs(leave.end_date).add(1, 'day').format('YYYY-MM-DD');
                return {
                    title: '',
                    start: leave.start_date,
                    end: endDate,
                    classNames: leave.status === 'pending' ? ['pending-request'] : ['approved-request'],
                    extendedProps: {
                        status: leave.status.charAt(0).toUpperCase() + leave.status.slice(1)
                    },
                    display: 'background'
                };
            });

            let dailyEvents = {};
            leaves.forEach(leave => {
                let current = dayjs(leave.start_date);
                const end = dayjs(leave.end_date);
                while(current.isBefore(end) || current.isSame(end)) {
                    const dateStr = current.format('YYYY-MM-DD');
                    if(!dailyEvents[dateStr]) {
                        dailyEvents[dateStr] = [];
                    }
                    dailyEvents[dateStr].push({
                        name: employees[leave.employee_id] || 'Unknown Employee',
                        status: leave.status
                    });
                    current = current.add(1, 'day');
                }
            });

            for(const date in dailyEvents){
                const uniquePending = new Set(dailyEvents[date].filter(e => e.status === 'pending').map(e => e.name));
                const uniqueApproved = new Set(dailyEvents[date].filter(e => e.status === 'approved').map(e => e.name));

                if(uniqueApproved.size > 0){
                    calendarEvents.push({
                        start: date,
                        display: 'dot',
                        title: `${Array.from(uniqueApproved).join(', ')} (On Leave)`,
                        color: '#dc3545',
                        textColor: '#fff',
                        classNames: ['approved-request']
                    });
                }
                if(uniquePending.size > 0){
                    calendarEvents.push({
                        start: date,
                        display: 'dot',
                        color: '#ffc107',
                        textColor: '#000',
                        classNames: ['pending-request'],
                        title: `${Array.from(uniquePending).join(', ')} (Pending)`
                    });
                }
            }

            const calendar = new FullCalendar.Calendar(calendarEl, {
                themeSystem: 'bootstrap5',
                bootstrapFontAwesome: {
                    close: 'fa-times-circle',
                    prev: 'fa-arrow-left',
                    next: 'fa-arrow-right',
                    prevYear: 'fa-backward',
                    nextYear: 'fa-forward'
                },
                initialView: 'dayGridMonth',
                initialDate: dayjs().format('YYYY-MM-DD'),
                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'dayGridMonth,timeGridWeek,listWeek'
                },
                events: calendarEvents,
                eventDidMount: function(info) {
                    if (info.event.display === 'dot') {
                        const dotEl = info.el.querySelector('.fc-event-dot');
                        if (dotEl) {
                            dotEl.style.width = '8px';
                            dotEl.style.height = '8px';
                            dotEl.style.borderRadius = '50%';
                            dotEl.style.backgroundColor = info.event.classNames.includes('pending-request') ? '#ffc107' : '#dc3545';
                        }
                    }
                },

                eventBorderColor: '#dee2e6',
                dayGridMonth: {
                    dayMaxEvents: 3
                }
            });
            calendar.render();

            window.addEventListener('resize', () => {
                drawCharts();
            });

        });
    </script>

<?php $this->endSection() ?>






   






