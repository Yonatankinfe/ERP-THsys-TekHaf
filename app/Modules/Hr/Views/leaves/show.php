<?php 
use Bonfire\Users\Models\UserModel;
$leaveConstantsClass = \App\Modules\Hr\Constants\LeaveConstants::class;
$leaveConstant = static function (string $name) use ($leaveConstantsClass) {
    return constant($leaveConstantsClass . '::' . $name);
};
$leaveViewConstantsClass = \App\Modules\Hr\Constants\LeaveViewConstants::class;
$leaveViewMethod = static function (string $name) use ($leaveViewConstantsClass) {
    return call_user_func([$leaveViewConstantsClass, $name]);
};
$userModel = new UserModel();
?>

<?php $this->extend('master') ?>
<?php $this->section('styles') ?>
<style><?= file_get_contents(APPPATH . 'Modules/Hr/Views/assets/leave-admin.css') ?></style>
<?php $this->endSection() ?>
<?php $this->section('main') ?>
<div class="lv-overview-page is-loading" aria-busy="true">
<script>
    (function () {
        const page = document.currentScript.closest('.lv-overview-page');
        const readyParts = new Set();
        let minimumTimePassed = false;
        const requiredParts = ['tables', 'calendar', 'leaveTypeChart', 'monthlyChart'];
        const revealOverview = () => {
            if (!page?.classList.contains('is-loading')) return;
            page.classList.remove('is-loading');
            page.removeAttribute('aria-busy');
            window.requestAnimationFrame(() => {
                if (!window.google?.charts?.setOnLoadCallback) return;
                window.google.charts.setOnLoadCallback(() => {
                    window.drawLeaveTypeChart?.();
                    window.drawMonthlyLeaveChart?.();
                });
            });
        };
        const finishLoading = () => {
            if (minimumTimePassed && requiredParts.every(part => readyParts.has(part))) {
                revealOverview();
            }
        };

        window.markLeaveOverviewReady = part => {
            readyParts.add(part);
            finishLoading();
        };

        window.setTimeout(() => {
            minimumTimePassed = true;
            finishLoading();
        }, 350);
        window.setTimeout(revealOverview, 5000);
    })();
</script>
<x-page-head>
    <div class="lv-overview-heading">
        <div class="lv-overview-heading-copy">
            <a href="<?= $adminLink ?>" class="lv-back-link"><i class="fas fa-arrow-left" aria-hidden="true"></i><?= lang('Hr.leaveTitle') ?></a>
            <div>
                <h2><?= ! is_null($department->id ?? null) ? lang('Hr.editDepartment') : lang('Hr.overView') ?></h2>
                <p>See what’s happening across leave requests, upcoming plans, and team availability.</p>
            </div>
        </div>
    </div>
</x-page-head>

<div class="lv-overview-skeleton" aria-hidden="true">
    <div class="row row-cols-1 row-cols-md-2 row-cols-xl-4 g-3 mb-4 lv-overview-skeleton-stats">
        <?php for ($skeletonCard = 0; $skeletonCard < 4; $skeletonCard++): ?>
            <div class="col"><div class="lv-overview-skeleton-card lv-overview-skeleton-kpi"><span class="lv-overview-skeleton-line is-label"></span><span class="lv-overview-skeleton-line is-value"></span></div></div>
        <?php endfor; ?>
    </div>

    <div class="row row-cols-1 row-cols-lg-2 g-3 mb-4 lv-overview-skeleton-charts">
        <div class="col"><div class="lv-overview-skeleton-card lv-overview-skeleton-chart"><span class="lv-overview-skeleton-line is-title"></span><div class="lv-overview-skeleton-donut"><i></i></div></div></div>
        <div class="col"><div class="lv-overview-skeleton-card lv-overview-skeleton-chart"><span class="lv-overview-skeleton-line is-title"></span><div class="lv-overview-skeleton-bars"><?php for ($bar = 0; $bar < 8; $bar++): ?><span></span><?php endfor; ?></div></div></div>
    </div>

    <section class="lv-overview-skeleton-surface lv-overview-skeleton-calendar">
        <div class="lv-overview-skeleton-section-head"><div><span class="lv-overview-skeleton-line is-title"></span><span class="lv-overview-skeleton-line is-subtitle"></span></div></div>
        <div class="lv-overview-skeleton-tabs"><span></span><span></span></div>
        <div class="lv-overview-skeleton-calendar-body">
            <div class="lv-overview-skeleton-calendar-top"><span></span><span></span></div>
            <div class="lv-overview-skeleton-weekdays"><?php for ($weekday = 0; $weekday < 7; $weekday++): ?><span class="lv-overview-skeleton-line"></span><?php endfor; ?></div>
            <div class="lv-overview-skeleton-days"><?php for ($day = 0; $day < 42; $day++): ?><span><i class="lv-overview-skeleton-line"></i><?php if ($day % 5 === 0): ?><i class="lv-overview-skeleton-line is-dot"></i><?php endif; ?></span><?php endfor; ?></div>
            <div class="lv-overview-skeleton-heatmap"><?php for ($cell = 0; $cell < 371; $cell++): ?><i class="lv-overview-skeleton-line"></i><?php endfor; ?></div>
        </div>
    </section>

    <section class="lv-overview-skeleton-surface lv-overview-skeleton-activity">
        <div class="lv-overview-skeleton-section-head"><div><span class="lv-overview-skeleton-line is-title"></span><span class="lv-overview-skeleton-line is-subtitle"></span></div></div>
        <div class="lv-overview-skeleton-tabs"><span></span><span></span><span></span><span></span></div>
        <div class="lv-overview-skeleton-toolbar"><span></span><i></i></div>
        <div class="lv-overview-skeleton-table">
            <div class="lv-overview-skeleton-table-head"><?php for ($column = 0; $column < 6; $column++): ?><span class="lv-overview-skeleton-line"></span><?php endfor; ?></div>
            <?php for ($row = 0; $row < 5; $row++): ?><div class="lv-overview-skeleton-table-row"><?php for ($column = 0; $column < 6; $column++): ?><span class="lv-overview-skeleton-line<?= $column === 0 ? ' is-primary' : '' ?>"></span><?php endfor; ?></div><?php endfor; ?>
        </div>
    </section>
</div>

<!-- Stats Cards -->
    <div class="row row-cols-1 row-cols-md-2 row-cols-xl-4 g-3 mb-4 lv-overview-stats">
        <!-- Requests This Week -->
        <div class="col">
            <article class="erp-kpi lv-overview-stat">
                <div class="erp-kpi__label"><?= lang('Hr.requestsThisWeek') ?></div>
                <div id="requests-week" class="erp-kpi__value">--</div>
            </article>
        </div>
        <!-- Requests This Month -->
        <div class="col">
            <article class="erp-kpi lv-overview-stat">
                <div class="erp-kpi__label"><?= lang('Hr.requestsThisMonth') ?></div>
                <div id="requests-month" class="erp-kpi__value">--</div>
            </article>
        </div>
        <!-- Pending Requests -->
        <div class="col">
            <article class="erp-kpi lv-overview-stat">
                <div class="erp-kpi__label"><?= lang('Hr.pendingRequests') ?></div>
                <div id="pending-requests" class="erp-kpi__value">--</div>
            </article>
        </div>
        <!-- On Leave Today -->
        <div class="col">
            <article class="erp-kpi lv-overview-stat">
                <div class="erp-kpi__label"><?= lang('Hr.onLeaveToday') ?></div>
                <div id="on-leave-today" class="erp-kpi__value">--</div>
            </article>
        </div>
    </div>

        <!-- Charts -->
        <div class="row row-cols-1 row-cols-lg-2 g-3 mb-4 lv-overview-charts">
            <div class="col">
                <div class="card h-100 shadow-sm lv-overview-chart-card">
                    <div class="card-body">
                        <h3 class="card-title h5 fw-bold text-dark"><?= lang('Hr.leaveTypesDistribution') ?></h3>
                        <div id="piechart" class="w-100" style="height: 320px;"></div>
                    </div>
                </div>
            </div>


            <div class="col">
            <div class="card h-100 shadow-sm lv-overview-chart-card">
                <div class="card-body">
                    <h3 class="card-title h5 fw-bold text-dark"><?= lang('Hr.monthlyRequestTrends') ?></h3>
                    <div id="barchart_div" class="w-100" style="height: 320px;"></div>
                </div>
            </div>

            <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
            <script type="text/javascript">
                google.charts.load('current', {'packages':['corechart']});
                google.charts.setOnLoadCallback(drawMonthlyLeaveChart);

                function drawMonthlyLeaveChart() {
                    <?php if (!empty($monthlyCounts)): ?>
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
                        chartArea: {left: 58, top: 18, width: '82%', height: '76%'},
                        hAxis: {
                            title: '',
                            textStyle: {color: '#667687', fontSize: 11},
                            baselineColor: '#dfe5eb',
                            gridlines: {color: 'transparent'}
                        },
                        vAxis: {
                            title: 'Requests',
                            minValue: 0,
                            viewWindow: {min: 0},
                            format: '0',
                            textStyle: {color: '#667687', fontSize: 11},
                            gridlines: {color: '#edf0f3', count: 4},
                            baselineColor: '#dfe5eb'
                        },
                        colors: ['#1b5fa8'],
                        bar: {groupWidth: '48%'},
                        legend: {position: 'none'}
                    };

                    var chart = new google.visualization.ColumnChart(document.getElementById('barchart_div'));
                    chart.draw(data, options);
                    <?php else: ?>
                    document.getElementById('barchart_div').innerHTML = '<div class="lv-chart-empty"><span class="fas fa-chart-bar" aria-hidden="true"></span><strong>No monthly activity yet</strong><small>Requests will appear here as they are submitted.</small></div>';
                    <?php endif; ?>
                    window.markLeaveOverviewReady?.('monthlyChart');
                }
            </script>
        </div>
    </div>
            
<section class="lv-overview-surface lv-calendar-surface">
    <div class="lv-overview-section-head">
        <div><h3>Leave calendar</h3><p>View team leave by date, status, and daily activity.</p></div>
    </div>
    <div class="px-3 px-md-4">
        <ul class="nav nav-underline lv-overview-calendar-tabs" id="overview-calendar-tabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="overview-calendar-tab" data-bs-toggle="tab" data-bs-target="#overview-calendar-pane" type="button" role="tab" aria-controls="overview-calendar-pane" aria-selected="true">
                    <i data-lucide="calendar-days" aria-hidden="true"></i><?= lang('Hr.calendarView') ?>
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="overview-heatmap-tab" data-bs-toggle="tab" data-bs-target="#overview-heatmap-pane" type="button" role="tab" aria-controls="overview-heatmap-pane" aria-selected="false">
                    <i data-lucide="calendar-range" aria-hidden="true"></i><?= lang('Hr.calendarHeatmap') ?>
                </button>
            </li>
        </ul>
    </div>
    <div class="tab-content lv-overview-calendar-content">
        <div class="tab-pane fade show active" id="overview-calendar-pane" role="tabpanel" aria-labelledby="overview-calendar-tab" tabindex="0">
            <div class="lv-leave-calendar lv-overview-leave-calendar">
                <div class="lv-leave-calendar-header">
                    <div>
                        <strong><?= lang('Hr.leaveCalendarTitle') ?></strong>
                        <span><?= lang('Hr.leaveCalendarHint') ?></span>
                    </div>
                    <div class="lv-leave-calendar-controls" aria-label="<?= esc(lang('Hr.calendarView')) ?> navigation">
                        <button type="button" class="lv-leave-calendar-nav" data-overview-calendar-move="-1" aria-label="<?= esc(lang('Hr.previous')) ?>"><i data-lucide="chevron-left" aria-hidden="true"></i></button>
                        <strong id="overview-calendar-month" aria-live="polite"></strong>
                        <button type="button" class="lv-leave-calendar-nav" data-overview-calendar-move="1" aria-label="<?= esc(lang('Hr.next')) ?>"><i data-lucide="chevron-right" aria-hidden="true"></i></button>
                        <button type="button" class="lv-leave-calendar-today" data-overview-calendar-today><?= lang('Hr.today') ?></button>
                    </div>
                </div>
                <div class="lv-leave-calendar-legend" aria-label="<?= esc(lang('Hr.status')) ?>">
                    <span><i class="is-gray"></i><?= lang('Hr.statusDraft') ?></span>
                    <span><i class="is-amber"></i><?= lang('Hr.pending') ?></span>
                    <span><i class="is-green"></i><?= lang('Hr.approved') ?></span>
                    <span><i class="is-red"></i><?= lang('Hr.statusRejected') ?></span>
                </div>
                <div class="lv-leave-calendar-shell">
                    <div class="lv-leave-calendar-weekdays" id="overview-calendar-weekdays" aria-hidden="true"></div>
                    <div class="lv-leave-calendar-grid" id="overview-calendar-grid" role="grid" aria-label="<?= esc(lang('Hr.leaveCalendarTitle')) ?>"></div>
                </div>
                <div class="lv-leave-calendar-details" id="overview-calendar-details" aria-live="polite"></div>
            </div>
        </div>
        <div class="tab-pane fade" id="overview-heatmap-pane" role="tabpanel" aria-labelledby="overview-heatmap-tab" tabindex="0">
            <div class="lv-overview-heatmap">
                <div class="lv-overview-heatmap-heading">
                    <div><strong>Daily leave activity</strong><span>Each square represents a day. Darker squares mean more employees have leave requests covering that date.</span></div>
                    <div class="lv-overview-heatmap-legend" aria-label="Leave activity intensity">
                        <span>Less</span><i data-level="0"></i><i data-level="1"></i><i data-level="2"></i><i data-level="3"></i><i data-level="4"></i><span>More</span>
                    </div>
                </div>
                <div class="lv-overview-heatmap-scroll"><div id="overview-leave-heatmap" class="lv-overview-heatmap-grid" aria-label="Calendar heat map of leave activity"></div></div>
                <div id="overview-heatmap-details" class="lv-overview-heatmap-details" aria-live="polite"></div>
            </div>
        </div>
    </div>
</section>


 <section class="lv-overview-surface lv-requests-surface">
    <div class="lv-overview-section-head lv-request-section-head">
        <div><h3>Leave activity</h3><p>Search requests and planned leave, then narrow results by date or leave type.</p></div>
    </div>
    <!-- Including Flatpickr CSS and JS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    
    <ul class="nav nav-underline mb-4 p-2" id="leaveTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active text-dark fw-semibold" id="general-tab" data-bs-toggle="tab" 
                data-bs-target="#general-pane" type="button" role="tab" aria-controls="general-pane" aria-selected="true">
                <i data-lucide="users" class="me-1 text-secondary" style="width:16px;"></i> <?= lang('Hr.general') ?> <span class="lv-tab-count"><?= number_format(count($leaves ?? [])) ?></span>
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link text-secondary fw-medium" id="on-leave-tab" data-bs-toggle="tab" 
                data-bs-target="#on-leave-pane" type="button" role="tab" aria-controls="on-leave-pane" aria-selected="false">
                <i data-lucide="user-check" class="me-1 text-muted" style="width:16px;"></i> <?= lang('Hr.onLeave') ?> <span class="lv-tab-count"><?= number_format(count($leavesForChart ?? [])) ?></span>
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link text-secondary fw-medium" id="pending-tab" data-bs-toggle="tab" 
                data-bs-target="#pending-pane" type="button" role="tab" aria-controls="pending-pane" aria-selected="false">
                <i data-lucide="clock" class="me-1 text-muted" style="width:16px;"></i> <?= lang('Hr.pendingRequests') ?> <span class="lv-tab-count"><?= number_format(count(array_filter($leaves ?? [], static fn ($leave) => $leave->status === $leaveConstant('STATUS_PENDING')))) ?></span>
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link text-secondary fw-medium" id="leave-plan-tab" data-bs-toggle="tab" 
                data-bs-target="#leave-plan-pane" type="button" role="tab" aria-controls="leave-plan-pane" aria-selected="false">
                <i data-lucide="briefcase" class="me-1 text-muted" style="width:16px;"></i> <?= lang('Hr.leavePlan') ?> <span class="lv-tab-count"><?= number_format(count($planDates ?? [])) ?></span>
            </button>
        </li>
    </ul>

    <!-- Tab Content -->
    <div class="tab-content" id="leaveTabsContent">

        <!-- General Tab (Approved + Pending) -->
        <div class="tab-pane fade show active" id="general-pane" role="tabpanel" aria-labelledby="general-tab" tabindex="0">
            <div class="col-md-16 pt-3 pb-3 lv-overview-toolbar">
                <div class="position-relative">
                    <div class="lv-overview-toolbar-controls">
                        <label class="lv-overview-search" for="general-search-filter">
                            <i class="fas fa-search" aria-hidden="true"></i>
                            <input type="search" id="general-search-filter" placeholder="Search leaves..." autocomplete="off">
                        </label>
                        <button id="general-filter-toggle-button" class="erp-btn erp-btn--ghost lv-overview-filter-toggle" type="button" aria-expanded="false" aria-controls="general-filter-panel">
                            <i class="fas fa-sliders-h" aria-hidden="true"></i><span><?= lang('Hr.filters') ?></span>
                        </button>
                    </div>

                    <div id="general-filter-panel" class="d-none lv-overview-filter-panel">
                        <div class="card lv-overview-filter-card">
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
                            <?php if (in_array($leave->status, [
                                $leaveConstant('STATUS_APPROVED'),
                                $leaveConstant('STATUS_PENDING'),
                            ], true)) : ?>
                                <?php
                                $employeeName = $employees[$leave->employee_id] ?? 'N/A';
                                $leaveTypeName = $leaveTypes[$leave->leave_type_id] ?? 'N/A';
                                $statusBadge = strtolower((string) $leave->status);
                                $statusText = ucfirst($leave->status);
                                ?>
                                <tr>
                                    <td class="px-4 py-2" data-label="<?= esc(lang('Hr.employee')) ?>">
                                        <div class="fw-medium"><?= esc($employeeName) ?></div>
                                        <div class="small text-muted">
                                            <?php if(!empty($leave->phone_number)): ?>
                                                <?= esc('+251 '.$leave->phone_number ?? '') ?>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                    <td class="px-4 py-2" data-label="<?= esc(lang('Hr.leaveType')) ?>">
                                        <div class="fw-medium"><?= esc($leaveTypeName) ?></div>
                                    </td>
                                    <td class="px-4 py-2" data-label="<?= esc(lang('Hr.startDate')) ?>">
                                        <div class="fw-medium"><?= date('M j, Y', strtotime($leave->start_date)) ?></div>
                                    </td>
                                    <td class="px-4 py-2" data-label="<?= esc(lang('Hr.endDate')) ?>">
                                        <div class="fw-medium"><?= date('M j, Y', strtotime($leave->end_date)) ?></div>
                                    </td>
                                    <td class="px-4 py-2" data-label="<?= esc(lang('Hr.status')) ?>">
                                        <span class="status-badge <?= esc($statusBadge) ?>"><?= esc($statusText) ?></span>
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
            <div class="col-md-16 pt-3 pb-3 lv-overview-toolbar">
                <div class="position-relative">
                    <div class="lv-overview-toolbar-controls">
                        <label class="lv-overview-search" for="on-leave-search-filter">
                            <i class="fas fa-search" aria-hidden="true"></i>
                            <input type="search" id="on-leave-search-filter" placeholder="Search on leave..." autocomplete="off">
                        </label>
                        <button id="on-leave-filter-toggle-button" class="erp-btn erp-btn--ghost lv-overview-filter-toggle" type="button" aria-expanded="false" aria-controls="on-leave-filter-panel">
                            <i class="fas fa-sliders-h" aria-hidden="true"></i><span><?= lang('Hr.filters') ?></span>
                        </button>
                    </div>

                    <div id="on-leave-filter-panel" class="d-none lv-overview-filter-panel">
                        <div class="card lv-overview-filter-card">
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
                            <?php if ($leave->status === $leaveConstant('STATUS_APPROVED')) : ?>
                                <?php
                                $employeeName = $employees[$leave->employee_id] ?? 'N/A';
                                $leaveTypeName = $leaveTypes[$leave->leave_type_id] ?? 'N/A';
                                $statusBadge = 'approved';
                                $statusText = 'Approved';
                                ?>
                                <tr>
                                    <td class="px-4 py-2" data-label="<?= esc(lang('Hr.employee')) ?>">
                                        <div class="fw-medium"><?= esc($employeeName) ?></div>
                                        <div class="small text-muted">
                                            <?php if(!empty($leave->phone_number)): ?>
                                                <?= esc('+251 '.$leave->phone_number ?? '') ?>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                    <td class="px-4 py-2" data-label="<?= esc(lang('Hr.leaveType')) ?>">
                                        <div class="fw-medium"><?= esc($leaveTypeName) ?></div>
                                    </td>
                                    <td class="px-4 py-2" data-label="<?= esc(lang('Hr.startDate')) ?>">
                                        <div class="fw-medium"><?= date('M j, Y', strtotime($leave->start_date)) ?></div>
                                    </td>
                                    <td class="px-4 py-2" data-label="<?= esc(lang('Hr.endDate')) ?>">
                                        <div class="fw-medium"><?= date('M j, Y', strtotime($leave->end_date)) ?></div>
                                    </td>
                                    <td class="px-4 py-2" data-label="<?= esc(lang('Hr.status')) ?>">
                                        <span class="status-badge <?= esc($statusBadge) ?>"><?= esc($statusText) ?></span>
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
            <div class="col-md-16 pt-3 pb-3 lv-overview-toolbar">
                <div class="position-relative">
                    <div class="lv-overview-toolbar-controls">
                        <label class="lv-overview-search" for="pending-search-filter">
                            <i class="fas fa-search" aria-hidden="true"></i>
                            <input type="search" id="pending-search-filter" placeholder="Search pending requests..." autocomplete="off">
                        </label>
                        <button id="pending-filter-toggle-button" class="erp-btn erp-btn--ghost lv-overview-filter-toggle" type="button" aria-expanded="false" aria-controls="pending-filter-panel">
                            <i class="fas fa-sliders-h" aria-hidden="true"></i><span><?= lang('Hr.filters') ?></span>
                        </button>
                    </div>

                    <div id="pending-filter-panel" class="d-none lv-overview-filter-panel">
                        <div class="card lv-overview-filter-card">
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
                            <?php if ($leave->status === $leaveConstant('STATUS_PENDING')) : ?>
                                <?php
                                $employeeName = $employees[$leave->employee_id] ?? 'N/A';
                                $leaveTypeName = $leaveTypes[$leave->leave_type_id] ?? 'N/A';
                                $statusBadge = 'pending';
                                $statusText = 'Pending';
                                ?>
                                <tr>
                                    <td class="px-4 py-2" data-label="<?= esc(lang('Hr.employee')) ?>">
                                        <div class="fw-medium"><?= esc($employeeName) ?></div>
                                        <div class="small text-muted">
                                            <?php if(!empty($leave->phone_number)): ?>
                                                <?= esc('+251 '.$leave->phone_number ?? '') ?>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                    <td class="px-4 py-2" data-label="<?= esc(lang('Hr.leaveType')) ?>">
                                        <div class="fw-medium"><?= esc($leaveTypeName) ?></div>
                                    </td>
                                    <td class="px-4 py-2" data-label="<?= esc(lang('Hr.startDate')) ?>">
                                        <div class="fw-medium"><?= date('M j, Y', strtotime($leave->start_date)) ?></div>
                                    </td>
                                    <td class="px-4 py-2" data-label="<?= esc(lang('Hr.endDate')) ?>">
                                        <div class="fw-medium"><?= date('M j, Y', strtotime($leave->end_date)) ?></div>
                                    </td>
                                    <td class="px-4 py-2" data-label="<?= esc(lang('Hr.status')) ?>">
                                        <span class="status-badge <?= esc($statusBadge) ?>"><?= esc($statusText) ?></span>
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
            <div class="col-md-16 pt-3 pb-3 lv-overview-toolbar">
                <div class="position-relative">
                    <div class="lv-overview-toolbar-controls">
                        <label class="lv-overview-search" for="leave-plan-search-filter">
                            <i class="fas fa-search" aria-hidden="true"></i>
                            <input type="search" id="leave-plan-search-filter" placeholder="Search leave plans..." autocomplete="off">
                        </label>
                        <button id="leave-plan-filter-toggle-button" class="erp-btn erp-btn--ghost lv-overview-filter-toggle" type="button" aria-expanded="false" aria-controls="leave-plan-filter-panel">
                            <i class="fas fa-sliders-h" aria-hidden="true"></i><span><?= lang('Hr.filters') ?></span>
                        </button>
                    </div>
                    <div id="leave-plan-filter-panel" class="d-none lv-overview-filter-panel">
                        <div class="card lv-overview-filter-card">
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
                                    <td class="px-4 py-2" data-label="<?= esc(lang('Hr.employee')) ?>">
                                        <div class="fw-medium"><?= esc($employeeName) ?></div>
                                    </td>
                                    <td class="px-4 py-2" data-label="<?= esc(lang('Hr.startDate')) ?>">
                                        <div class="fw-medium"><?= date('M j, Y', strtotime($date->start_date)) ?></div>
                                    </td>
                                    <td class="px-4 py-2" data-label="<?= esc(lang('Hr.endDate')) ?>">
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
                "responsive": false,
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
                "responsive": false,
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
                "responsive": false,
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
                "responsive": false,
                "autoWidth": false,
                "pageLength": 10
            });
            window.markLeaveOverviewReady?.('tables');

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
            $('#on-leave-search-filter').on('input', function() {
                onLeaveTable.search(this.value).draw();
            });

            // --- Real-time search for Pending ---
            $('#pending-search-filter').on('input', function() {
                pendingTable.search(this.value).draw();
            });

            // --- Custom Filter Logic for General ---
            $('#general-leave-type-filter').on('change', function() {
                generalTable.column(1).search(this.value).draw();
            });

            // --- Real-time search for Leave Plan ---
            $('#leave-plan-search-filter').on('input', function() {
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
                const opening = panel.hasClass('d-none');
                panel.toggleClass('d-none');
                const toggleId = panel.attr('id').replace('-filter-panel', '-filter-toggle-button');
                $('#' + toggleId).attr('aria-expanded', opening ? 'true' : 'false');
            };

            const closeFilterPanel = (panel) => {
                panel.addClass('d-none');
                const toggleId = panel.attr('id').replace('-filter-panel', '-filter-toggle-button');
                $('#' + toggleId).attr('aria-expanded', 'false');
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
                closeFilterPanel(generalFilterPanel);
            });

            // --- Clear all filters for On Leave ---
            onLeaveClearButton.on('click', function() {
                $('#on-leave-search-filter').val('');
                $('#on-leave-type-filter').val('');
                $('#on-leave-start-date-filter').val('');
                $('#on-leave-end-date-filter').val('');
                onLeaveTable.search('').columns().search('').draw();
                closeFilterPanel(onLeaveFilterPanel);
            });

            // --- Clear all filters for Pending ---
            pendingClearButton.on('click', function() {
                $('#pending-search-filter').val('');
                $('#pending-leave-type-filter').val('');
                $('#pending-start-date-filter').val('');
                $('#pending-end-date-filter').val('');
                pendingTable.search('').columns().search('').draw();
                closeFilterPanel(pendingFilterPanel);
            });

              // --- Clear all filters for Leave Plan ---
              leavePlanClearButton.on('click', function() {
                $('#leave-plan-search-filter').val('');
                $('#leave-plan-department-filter').val('');
                $('#leave-plan-start-date-filter').val('');
                $('#leave-plan-end-date-filter').val('');
                leavePlanTable.search('').columns().search('').draw();
                closeFilterPanel(leavePlanFilterPanel);
            });

            // --- Close filter panels when clicking outside ---
            $(window).on('click', function(event) {
                // General Panel
                const isClickInsideGeneralPanel = generalFilterPanel.is(event.target) || generalFilterPanel.has(event.target).length > 0;
                const isClickOnGeneralToggleButton = generalFilterToggleButton.is(event.target) || generalFilterToggleButton.has(event.target).length > 0;
                if (!generalFilterPanel.hasClass('d-none') && !isClickInsideGeneralPanel && !isClickOnGeneralToggleButton) {
                    closeFilterPanel(generalFilterPanel);
                }
                // On Leave Panel
                const isClickInsideOnLeavePanel = onLeaveFilterPanel.is(event.target) || onLeaveFilterPanel.has(event.target).length > 0;
                const isClickOnOnLeaveToggleButton = onLeaveFilterToggleButton.is(event.target) || onLeaveFilterToggleButton.has(event.target).length > 0;
                if (!onLeaveFilterPanel.hasClass('d-none') && !isClickInsideOnLeavePanel && !isClickOnOnLeaveToggleButton) {
                    closeFilterPanel(onLeaveFilterPanel);
                }
                // Pending Panel
                const isClickInsidePendingPanel = pendingFilterPanel.is(event.target) || pendingFilterPanel.has(event.target).length > 0;
                const isClickOnPendingToggleButton = pendingFilterToggleButton.is(event.target) || pendingFilterToggleButton.has(event.target).length > 0;
                if (!pendingFilterPanel.hasClass('d-none') && !isClickInsidePendingPanel && !isClickOnPendingToggleButton) {
                    closeFilterPanel(pendingFilterPanel);
                }

                 // Leave Plan Panel
                 const isClickInsideLeavePlanPanel = leavePlanFilterPanel.is(event.target) || leavePlanFilterPanel.has(event.target).length > 0;
                const isClickOnLeavePlanToggleButton = leavePlanFilterToggleButton.is(event.target) || leavePlanFilterToggleButton.has(event.target).length > 0;
                if (!leavePlanFilterPanel.hasClass('d-none') && !isClickInsideLeavePlanPanel && !isClickOnLeavePlanToggleButton) {
                    closeFilterPanel(leavePlanFilterPanel);
                }
            });
        });
    </script>
</section>


        <!-- Google Charts Loader -->
        <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
        <!-- Bootstrap JS -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0Yz6Y3H130s9x1MUv8mGZm81iYxZ8m3" crossorigin="anonymous"></script>
        <!-- Day.js + Plugins -->
        <script src="https://cdn.jsdelivr.net/npm/dayjs@1/dayjs.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/dayjs@1/plugin/utc.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/dayjs@1/plugin/timezone.js"></script>
    
    <script type="text/javascript">
      google.charts.load('current', {'packages':['corechart']});
      google.charts.setOnLoadCallback(drawLeaveTypeChart);

      function drawLeaveTypeChart() {
        <?php if (!empty($leaveCounts)): ?>
        var data = google.visualization.arrayToDataTable([
          ['leave type name', 'Number of Leaves'],
            <?php foreach ($leaveCounts as $item): ?>
                ['<?= esc($item->name) ?>', <?= esc($item->count) ?>],
            <?php endforeach; ?>
        ]);

        var options = {
          title: '',
          colors: ['#0d6efd', '#198754', '#ffc107', '#6f42c1', '#dc3545', '#17a2b8'],
          pieHole: 0.42,
          pieSliceText: 'value',
          chartArea: {left: 8, top: 10, width: '94%', height: '88%'},
          legend: {
            position: document.getElementById('piechart').clientWidth < 540 ? 'bottom' : 'right',
            alignment: 'center',
            textStyle: {color: '#526274', fontSize: 12}
          },
        };

        var chart = new google.visualization.PieChart(document.getElementById('piechart'));
        chart.draw(data, options);
        <?php else: ?>
        document.getElementById('piechart').innerHTML = '<div class="lv-chart-empty"><span class="fas fa-chart-pie" aria-hidden="true"></span><strong>No leave activity yet</strong><small>Leave type distribution will appear here.</small></div>';
        <?php endif; ?>
        window.markLeaveOverviewReady?.('leaveTypeChart');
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
                'id' => $leave->id,
                'hash_id' => $leave->hash_id,
                'employee_id' => $leave->employee_id,
                'start_date' => $leave->start_date,
                'end_date' => $leave->end_date,
                'status' => $leave->status,
                'leave_type_id' => $leave->leave_type_id,
                'days_needed' => $leave->days_needed ?? null,
                'return_date' => $leave->return_date ?? null,
                'reference' => 'LV-' . strtoupper(substr((string) ($leave->hash_id ?? ''), 0, 8)),
                'url' => ! empty($leave->hash_id) ? url_to('leave-show', $leave->hash_id) : '',
            ];
        }, $leaves), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>;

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
                    if (leave.status === <?= json_encode($leaveConstant('STATUS_PENDING')) ?>) {
                        pendingRequests++;
                    }
                    const endDate = dayjs(leave.end_date).tz("Etc/UTC");
                    if (leave.status === <?= json_encode($leaveConstant('STATUS_APPROVED')) ?> && today.isAfter(startDate.subtract(1, 'day')) && today.isBefore(endDate.add(1, 'day'))) {
                        onLeaveToday++;
                    }
                });

                document.getElementById('requests-week').textContent = requestsWeek;
                document.getElementById('requests-month').textContent = requestsMonth;
                document.getElementById('pending-requests').textContent = pendingRequests;
                document.getElementById('on-leave-today').textContent = onLeaveToday;
            }

            updateStats();



           // --- CALENDAR + ACTIVITY HEAT MAP ---
            const overviewCalendar = document.querySelector('.lv-overview-leave-calendar');
            const calendarMonthTitle = document.getElementById('overview-calendar-month');
            const calendarWeekdays = document.getElementById('overview-calendar-weekdays');
            const calendarGrid = document.getElementById('overview-calendar-grid');
            const calendarDetails = document.getElementById('overview-calendar-details');
            const heatmapEl = document.getElementById('overview-leave-heatmap');
            const heatmapDetailsEl = document.getElementById('overview-heatmap-details');
            const dailyEvents = Object.create(null);
            const uniqueLeaveRequests = new Map();

            const dateKey = date => date.getFullYear() + '-' + String(date.getMonth() + 1).padStart(2, '0') + '-' + String(date.getDate()).padStart(2, '0');
            const parseLocalDate = value => {
                const [year, month, day] = String(value).slice(0, 10).split('-').map(Number);
                return new Date(year, month - 1, day);
            };
            const addDays = (date, amount) => {
                const result = new Date(date.getFullYear(), date.getMonth(), date.getDate());
                result.setDate(result.getDate() + amount);
                return result;
            };
            const formatDate = value => new Intl.DateTimeFormat(undefined, { year: 'numeric', month: 'short', day: 'numeric' }).format(parseLocalDate(value));
            const escapeHtml = value => String(value ?? '').replace(/[&<>"']/g, character => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' })[character]);
            const leaveStatusLabels = <?= json_encode(
                $leaveViewMethod('overviewStatusLabels'),
                JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT
            ) ?>;
            const leaveStatusTones = <?= json_encode(
                $leaveViewMethod('statusTones'),
                JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT
            ) ?>;

            leaves.forEach((leave, index) => {
                const status = String(leave.status || '').toLowerCase();
                if (!status || !leave.start_date || !leave.end_date) return;

                const requestKey = String(leave.id || leave.hash_id || `${leave.employee_id}-${leave.start_date}-${leave.end_date}-${leave.leave_type_id}-${index}`);
                if (uniqueLeaveRequests.has(requestKey)) return;

                const start = parseLocalDate(leave.start_date);
                const end = parseLocalDate(leave.end_date);
                if (end < start) return;

                const entry = {
                    id: requestKey,
                    employeeId: leave.employee_id,
                    name: employees[leave.employee_id] || 'Unknown employee',
                    leaveType: leaveTypes[leave.leave_type_id] || 'Leave request',
                    status,
                    statusLabel: leaveStatusLabels[status] || status.charAt(0).toUpperCase() + status.slice(1),
                    statusTone: leaveStatusTones[status] || 'gray',
                    startDate: String(leave.start_date).slice(0, 10),
                    endDate: String(leave.end_date).slice(0, 10),
                    daysNeeded: leave.days_needed ?? '',
                    returnDate: leave.return_date ? String(leave.return_date).slice(0, 10) : '',
                    reference: leave.reference || '',
                    url: leave.url || '',
                };
                uniqueLeaveRequests.set(requestKey, entry);

                for (let current = start; current <= end; current = addDays(current, 1)) {
                    const day = dateKey(current);
                    if (!dailyEvents[day]) dailyEvents[day] = [];
                    dailyEvents[day].push(entry);
                }
            });

            const uniqueEmployeesForDay = entries => new Set(entries.map(entry => entry.employeeId || entry.name));
            const maxDailyHeadcount = Object.values(dailyEvents).reduce((max, entries) => Math.max(max, uniqueEmployeesForDay(entries).size), 0);
            const activityLevel = (count, maxCount) => count === 0 ? 0 : (maxCount < 2 || count === 1 ? 1 : (count < 4 ? 2 : (count < 7 ? 3 : 4)));

            const showHeatmapDay = (day, selectedCell = null) => {
                heatmapEl.querySelectorAll('[data-day]').forEach(cell => {
                    cell.removeAttribute('data-selected');
                    cell.setAttribute('aria-pressed', 'false');
                });
                if (selectedCell) {
                    selectedCell.setAttribute('data-selected', 'true');
                    selectedCell.setAttribute('aria-pressed', 'true');
                }

                const requests = dailyEvents[day] || [];
                const employeeCount = uniqueEmployeesForDay(requests).size;
                let html = `<div class="lv-overview-heatmap-details-head"><strong>${escapeHtml(formatDate(day))}</strong><span>${employeeCount} ${employeeCount === 1 ? 'employee' : 'employees'} · ${requests.length} ${requests.length === 1 ? 'leave request' : 'leave requests'}</span></div>`;

                if (!requests.length) {
                    html += '<div>No leave activity on this date.</div>';
                    heatmapDetailsEl.innerHTML = html;
                    return;
                }

                requests.forEach(request => {
                    const period = request.startDate === request.endDate
                        ? formatDate(request.startDate)
                        : `${formatDate(request.startDate)} – ${formatDate(request.endDate)}`;
                    const employeeName = request.url
                        ? `<a class="lv-overview-heatmap-person" href="${escapeHtml(request.url)}">${escapeHtml(request.name)}</a>`
                        : `<strong>${escapeHtml(request.name)}</strong>`;
                    html += `<div class="lv-overview-heatmap-entry">
                        <div class="lv-overview-heatmap-entry-main">
                            ${employeeName}
                            <small>${escapeHtml(request.leaveType)} · ${escapeHtml(period)}${request.daysNeeded !== '' ? ` · ${escapeHtml(request.daysNeeded)} days` : ''}</small>
                        </div>
                        <span class="lv-overview-status is-${escapeHtml(request.statusTone)}">${escapeHtml(request.statusLabel)}</span>
                    </div>`;
                });
                heatmapDetailsEl.innerHTML = html;
            };

            const renderOverviewHeatmap = () => {
                const today = new Date();
                let start = addDays(today, -364);
                start = addDays(start, -((start.getDay() + 6) % 7));
                const weeks = [];
                let previousMonth = '';

                for (let weekIndex = 0; weekIndex < 53; weekIndex++) {
                    const weekDate = addDays(start, weekIndex * 7);
                    let monthLabel = '';
                    let cells = '';

                    for (let weekday = 0; weekday < 7; weekday++) {
                        const date = addDays(weekDate, weekday);
                        const key = dateKey(date);
                        const monthKey = `${date.getFullYear()}-${date.getMonth()}`;
                        if (monthKey !== previousMonth) {
                            monthLabel = new Intl.DateTimeFormat(undefined, { month: 'short' }).format(date);
                            previousMonth = monthKey;
                        }
                        const count = uniqueEmployeesForDay(dailyEvents[key] || []).size;
                        const level = activityLevel(count, maxDailyHeadcount);
                        const label = `${count} ${count === 1 ? 'employee' : 'employees'} with leave requests on ${key}. Select for details.`;
                        cells += `<button type="button" class="lv-overview-heatmap-cell" data-level="${level}" data-day="${key}" title="${escapeHtml(label)}" aria-label="${escapeHtml(label)}" aria-pressed="false"></button>`;
                    }

                    weeks.push(`<div class="lv-overview-heatmap-week"><span class="lv-overview-heatmap-month">${escapeHtml(monthLabel)}</span>${cells}</div>`);
                }

                heatmapEl.innerHTML = `<div class="lv-overview-heatmap-layout">
                    <div class="lv-overview-heatmap-weekdays" aria-hidden="true"><span>Mon</span><span></span><span>Wed</span><span></span><span>Fri</span><span></span><span>Sun</span></div>
                    <div class="lv-overview-heatmap-weeks">${weeks.join('')}</div>
                </div>`;

                heatmapEl.addEventListener('click', event => {
                    const cell = event.target.closest('[data-day]');
                    if (cell) showHeatmapDay(cell.dataset.day, cell);
                });

                const firstVisibleDay = dateKey(start);
                const lastVisibleDay = dateKey(today);
                const latestActivity = Object.keys(dailyEvents).filter(day => day >= firstVisibleDay && day <= lastVisibleDay).sort().pop();
                showHeatmapDay(latestActivity || dateKey(today), heatmapEl.querySelector(`[data-day="${latestActivity || dateKey(today)}"]`));
            };

            renderOverviewHeatmap();

            const overviewCalendarLabels = <?= json_encode(
                $leaveViewMethod('calendarLabels'),
                JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT
            ) ?>;
            let visibleMonth = new Date(new Date().getFullYear(), new Date().getMonth(), 1);
            let selectedCalendarDay = dateKey(new Date());
            const monthText = new Intl.DateTimeFormat(undefined, { month: 'long', year: 'numeric' });
            const weekdayText = new Intl.DateTimeFormat(undefined, { weekday: 'short' });
            const requestsForCalendarDay = day => dailyEvents[day] || [];

            const renderCalendarWeekdays = () => {
                const monday = new Date(2024, 0, 1);
                calendarWeekdays.innerHTML = Array.from({ length: 7 }, (_, index) => {
                    const weekday = new Date(monday.getFullYear(), monday.getMonth(), monday.getDate() + index);
                    return `<span>${escapeHtml(weekdayText.format(weekday))}</span>`;
                }).join('');
            };

            const renderCalendarDetails = () => {
                const requests = requestsForCalendarDay(selectedCalendarDay);
                let html = `<div class="lv-leave-calendar-details-heading"><strong>${escapeHtml(formatDate(selectedCalendarDay))}</strong><span>${requests.length} ${requests.length === 1 ? 'leave request' : 'leave requests'}</span></div>`;

                if (!requests.length) {
                    calendarDetails.innerHTML = html + `<div class="lv-leave-calendar-empty">${escapeHtml(overviewCalendarLabels.noRequest)}</div>`;
                    return;
                }

                requests.forEach(request => {
                    const period = formatDate(request.startDate) + (request.startDate === request.endDate ? '' : ` – ${formatDate(request.endDate)}`);
                    const returning = request.returnDate ? `<small>${escapeHtml(overviewCalendarLabels.returning)}: ${escapeHtml(formatDate(request.returnDate))}</small>` : '';
                    const reference = request.reference ? ` · ${escapeHtml(request.reference)}` : '';
                    const days = request.daysNeeded !== '' ? `<small>${escapeHtml(overviewCalendarLabels.days)}: ${escapeHtml(request.daysNeeded)}</small>` : '';
                    const element = request.url ? 'a' : 'div';
                    const href = request.url ? ` href="${escapeHtml(request.url)}"` : '';

                    html += `<${element} class="lv-leave-calendar-entry"${href}>
                        <span class="lv-leave-calendar-entry-main">
                            <strong>${escapeHtml(request.name)} · ${escapeHtml(request.leaveType)}${reference}</strong>
                            <small>${escapeHtml(overviewCalendarLabels.period)}: ${escapeHtml(period)}</small>
                            ${days}${returning}
                            ${request.url ? `<small>${escapeHtml(overviewCalendarLabels.show)} →</small>` : ''}
                        </span>
                        <span class="lv-leave-calendar-status is-${escapeHtml(request.statusTone)}">${escapeHtml(request.statusLabel)}</span>
                    </${element}>`;
                });
                calendarDetails.innerHTML = html;
            };

            const renderOverviewCalendar = () => {
                calendarMonthTitle.textContent = monthText.format(visibleMonth);
                const firstOfMonth = new Date(visibleMonth.getFullYear(), visibleMonth.getMonth(), 1);
                const firstGridDate = new Date(firstOfMonth.getFullYear(), firstOfMonth.getMonth(), 1 - ((firstOfMonth.getDay() + 6) % 7));
                const today = dateKey(new Date());
                const cells = [];

                for (let index = 0; index < 42; index++) {
                    const date = addDays(firstGridDate, index);
                    const day = dateKey(date);
                    const requests = requestsForCalendarDay(day);
                    const classes = ['lv-leave-calendar-day'];
                    if (date.getMonth() !== visibleMonth.getMonth()) classes.push('is-outside');
                    if (day === selectedCalendarDay) classes.push('is-selected');
                    if (day === today) classes.push('is-today');

                    const summary = requests.length
                        ? ': ' + requests.map(request => `${request.name}: ${request.leaveType} (${request.statusLabel})`).join(', ')
                        : ': no leave requests';
                    const markers = requests.slice(0, 4).map(request => `<i class="lv-leave-calendar-event is-${escapeHtml(request.statusTone)}" title="${escapeHtml(request.statusLabel + ' · ' + request.leaveType)}" aria-hidden="true"></i>`).join('');
                    const count = requests.length ? `<span class="lv-leave-calendar-count">${requests.length}</span>` : '';

                    cells.push(`<button type="button" class="${classes.join(' ')}" role="gridcell" data-overview-calendar-day="${day}" aria-pressed="${day === selectedCalendarDay ? 'true' : 'false'}" aria-label="${escapeHtml(formatDate(day) + summary)}">
                        <span class="lv-leave-calendar-number">${date.getDate()}</span>
                        <span class="lv-leave-calendar-events">${markers}${count}</span>
                    </button>`);
                }

                calendarGrid.innerHTML = cells.join('');
                renderCalendarDetails();
            };

            renderCalendarWeekdays();
            renderOverviewCalendar();
            window.markLeaveOverviewReady?.('calendar');

            calendarGrid.addEventListener('click', event => {
                const dayButton = event.target.closest('[data-overview-calendar-day]');
                if (!dayButton) return;

                selectedCalendarDay = dayButton.dataset.overviewCalendarDay;
                const selectedDate = parseLocalDate(selectedCalendarDay);
                if (selectedDate.getMonth() !== visibleMonth.getMonth() || selectedDate.getFullYear() !== visibleMonth.getFullYear()) {
                    visibleMonth = new Date(selectedDate.getFullYear(), selectedDate.getMonth(), 1);
                    renderOverviewCalendar();
                    calendarGrid.querySelector(`[data-overview-calendar-day="${selectedCalendarDay}"]`)?.focus();
                    return;
                }

                calendarGrid.querySelectorAll('[data-overview-calendar-day]').forEach(button => {
                    const selected = button.dataset.overviewCalendarDay === selectedCalendarDay;
                    button.classList.toggle('is-selected', selected);
                    button.setAttribute('aria-pressed', selected ? 'true' : 'false');
                });
                renderCalendarDetails();
            });

            overviewCalendar.querySelectorAll('[data-overview-calendar-move]').forEach(button => {
                button.addEventListener('click', () => {
                    visibleMonth = new Date(visibleMonth.getFullYear(), visibleMonth.getMonth() + Number(button.dataset.overviewCalendarMove), 1);
                    renderOverviewCalendar();
                });
            });

            overviewCalendar.querySelector('[data-overview-calendar-today]').addEventListener('click', () => {
                selectedCalendarDay = dateKey(new Date());
                const today = parseLocalDate(selectedCalendarDay);
                visibleMonth = new Date(today.getFullYear(), today.getMonth(), 1);
                renderOverviewCalendar();
            });

            document.getElementById('overview-calendar-tab').addEventListener('shown.bs.tab', renderOverviewCalendar);

            window.addEventListener('resize', () => {
                google.charts.setOnLoadCallback(drawLeaveTypeChart);
                google.charts.setOnLoadCallback(drawMonthlyLeaveChart);
            });

        });
    </script>

 </div>
<?php $this->endSection() ?>






   






