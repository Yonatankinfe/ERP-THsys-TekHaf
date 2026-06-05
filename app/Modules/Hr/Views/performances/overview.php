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
    
    .icon-shape {
        width: 42px;
        height: 42px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 0.75rem;
    }
    .icon-shape i {
        width: 20px;
        height: 20px;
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
    .bg-soft-primary { background-color: #e0e7ff; color: #4338ca; }
    .bg-soft-success { background-color: #dcfce7; color: #15803d; }
    .bg-soft-warning { background-color: #fef9c3; color: #a16207; }
    .bg-soft-danger { background-color: #fee2e2; color: #b91c1c; }
    .bg-soft-info { background-color: #e0f2fe; color: #0369a1; }
    .bg-soft-purple { background-color: #f3e8ff; color: #7e22ce; }
</style>
<x-page-head>
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <a href="<?= url_to('performance-show', $performance->hash_id) ?>" class="text-decoration-none text-secondary small mb-2 d-inline-block">
                    <i class="fas fa-arrow-left me-1"></i> <?= lang('Hr.backToPerformance') ?>
                </a>
                <h2 class="fw-bold text-dark mb-1"><?= lang('Hr.performanceOverview', ['title' => esc($performance->title)]) ?></h2>
                <p class="text-muted mb-0">
                    <?= lang('Hr.dataPeriod') ?>: <span class="badge bg-light text-dark border ms-1" id="period-label"><?= $periodTitle ?></span>
                </p>
            </div>
       
        <div class="filter-bar d-flex gap-2 align-items-center flex-wrap">
            <div class="d-flex align-items-center text-muted small me-2">
                <i data-lucide="filter" class="me-1" style="width:16px"></i> <?= lang('Hr.filters') ?>:
            </div>
            <select id="filterChart" class="form-select" style="width: auto;">
                <option value="all" <?= $filter === 'all' ? 'selected' : '' ?>><?= lang('Hr.filterAllTime') ?></option>
                <option value="this_month" <?= $filter === 'this_month' ? 'selected' : '' ?>><?= lang('Hr.filterThisMonth') ?></option>
                <option value="past_30" <?= $filter === 'past_30' ? 'selected' : '' ?>><?= lang('Hr.filterPast30') ?></option>
                <option value="past_60" <?= $filter === 'past_60' ? 'selected' : '' ?>><?= lang('Hr.filterPast60') ?></option>
                <option value="past_90" <?= $filter === 'past_90' ? 'selected' : '' ?>><?= lang('Hr.filterPast90') ?></option>
                <option value="custom" <?= $filter === 'custom' ? 'selected' : '' ?>><?= lang('Hr.filterCustomRange') ?></option>
            </select>
            <div class="d-flex gap-2" style="display: none;">
                <input type="text" id="start_date" class="form-control flatpickr" placeholder="<?= lang('Hr.startDatePlaceholder') ?>" style="width: 140px;" value="<?= esc($startDate) ?>">
                <input type="text" id="end_date" class="form-control flatpickr" placeholder="<?= lang('Hr.endDatePlaceholder') ?>" style="width: 140px;" value="<?= esc($endDate) ?>">
            </div>
            <button id="applyFilter" class="btn btn-primary btn-sm px-3 rounded-3">
                 <?= lang('Hr.applyFilter') ?>
            </button>
        </div>
    </div>
</x-page-head>
<div class="row g-4 mb-5">
    <div class="col-6 col-md-3">
        <div class="card p-3 d-flex flex-row align-items-center border-0 shadow-sm">
            <div class="icon-shape bg-soft-info me-3"><i data-lucide="loader"></i></div>
            <div>
                <span class="text-label d-block"><?= lang('Hr.status') ?></span>
                <span class="badge rounded-pill bg-soft-<?= match($performance->status) {
                    'active', 'approved' => 'success',
                    'completed' => 'primary',
                    'draft' => 'secondary',
                    'pending' => 'warning',
                    'rejected' => 'danger',
                    default => 'secondary'
                } ?>"><?= lang('Hr.status' . ucfirst($performance->status)) ?></span>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card p-3 d-flex flex-row align-items-center border-0 shadow-sm">
            <div class="icon-shape bg-soft-purple me-3"><i data-lucide="calendar"></i></div>
            <div>
                <span class="text-label d-block"><?= lang('Hr.timeline') ?></span>
                <span class="text-value"><?= esc($performance->start_date ? date('M j', strtotime($performance->start_date)) : '-') ?> - <?= esc($performance->end_date ? date('M j, Y', strtotime($performance->end_date)) : '-') ?></span>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card p-3 d-flex flex-row align-items-center border-0 shadow-sm">
            <div class="icon-shape bg-soft-success me-3"><i data-lucide="pie-chart"></i></div>
            <div>
                <span class="text-label d-block"><?= lang('Hr.weight') ?></span>
                <span class="text-value"><?= esc($performance->total_weight ?? '0') ?>% <?= lang('Hr.weightAllocation') ?></span>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card p-3 d-flex flex-row align-items-center border-0 shadow-sm">
            <div class="icon-shape bg-soft-warning me-3"><i data-lucide="eye"></i></div>
            <div>
                <span class="text-label d-block"><?= lang('Hr.inReview') ?></span>
                <span class="text-value-lg"><?= $in_review ?></span>
            </div>
        </div>
    </div>
</div>
<div class="row row-cols-1 row-cols-lg-2 g-4 mb-5">
    <div class="col">
        <div class="card dashboard-card shadow-sm h-100">
            <div class="card-header-clean">
                <h5><?= lang('Hr.statusDistribution') ?></h5>
            </div>
            <div class="card-body">
                <div id="donut_chart" style="height: 350px;"></div>
            </div>
        </div>
    </div>

    <div class="col">
        <div class="card dashboard-card shadow-sm h-100">
            <div class="card-header-clean">
                <h5><?= lang('Hr.highestScorePerDepartment') ?></h5>
            </div>
            <div class="card-body">
                <div id="score_chart" style="height: 350px;"></div>
            </div>
        </div>
    </div>

    <div class="col">
        <div class="card dashboard-card shadow-sm h-100">
            <div class="card-header-clean">
                <h5><?= lang('Hr.goalsPerDepartment') ?></h5>
            </div>
            <div class="card-body">
                <div id="goals_chart" style="height: 350px;"></div>
            </div>
        </div>
    </div>

    


    <div class="col">
        <div class="card dashboard-card shadow-sm h-100">
            <div class="card-header-clean">
                <h5><?= lang('Hr.achievedVsTargetWeight') ?></h5>
            </div>

            <div class="card-body">
                <div id="achieved_chart" style="height: 350px;"></div>
            </div>
        </div>
    </div>


</div>

<x-admin-box>
    <div class="card-header-clean">
        <h5><?= lang('Hr.topDepartmentsByRating') ?></h5>
    </div>
     <div class="col px-3  py-2 mb-2">
        <p class="mb-1">
            <strong><?= lang('Hr.ratingVeryHigh') ?></strong>
        </p>
        <p class="mb-1">
            <strong><?= lang('Hr.ratingHigh') ?></strong>
        </p>
        <p class="mb-1">
            <strong><?= lang('Hr.ratingEncouraging') ?></strong>
        </p>
        <p class="mb-1">
            <strong><?= lang('Hr.ratingSatisfactory') ?></strong>
        </p>
        <p class="mb-0">
            <strong><?= lang('Hr.ratingLow') ?></strong>
        </p>
    </div>

    <div class="card-body">
        <div id="avg_chart" style="height: 350px;"></div>
    </div> 
</x-admin-box>

<x-admin-box>
<?php if (!empty($assignments)): ?>
    <div class="card border-0 mb-4">
        <div class="col-md-16 py-4">
            <div class="position-relative">
                <!-- Main filter bar -->
                <div class="d-flex justify-content-end">
                    <!-- Combined Search Input with Integrated Filter Button -->
                    <div class="position-relative w-100 w-sm-50 w-lg-40">
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="fas fa-search text-muted"></i></span>
                            <input type="search" id="search-filter" class="form-control border-start-0" placeholder="<?= lang('Hr.searchPlaceholder') ?>">
                            <button id="filter-toggle-button" class="btn btn-light border" type="button" aria-label="<?= lang('Hr.filters') ?>">
                                <i class="fas fa-sliders-h"></i>
                            </button>
                        </div>
                    </div>
                </div>
                <!-- Hidden Filter Panel -->
                <div id="filter-panel" class="d-none position-absolute top-100 end-0 w-100 w-md-75 w-lg-50 mt-2" style="z-index: 10;">
                    <div class="card shadow-lg">
                        <div class="card-body p-4">
                            <div class="row g-3">
                                <!-- Status Filter -->
                                <div class="col-md-6">
                                    <label for="status-filter" class=""><?= lang('Hr.statusFilter') ?></label>
                                    <select id="status-filter" class="form-select">
                                        <option value=""><?= lang('Hr.statusAll') ?></option>
                                        <option value="active"><?= lang('Hr.statusActive') ?></option>
                                        <option value="completed"><?= lang('Hr.statusCompleted') ?></option>
                                        <option value="assigned"><?= lang('Hr.statusAssigned') ?></option>
                                        <option value="draft"><?= lang('Hr.statusDraft') ?></option>
                                        <option value="in_review"><?= lang('Hr.statusInReview') ?></option>
                                        <option value="rejected"><?= lang('Hr.statusRejected') ?></option>
                                    </select>
                                </div>
                                <!-- Score Filter -->
                                <div class="col-md-6">
                                    <label for="score-filter" class=""><?= lang('Hr.scoreFilter') ?></label>
                                    <select id="score-filter" class="form-select">
                                        <option value=""><?= lang('Hr.scoreAll') ?></option>
                                        <option value="91-100"><?= lang('Hr.score91to100') ?></option>
                                        <option value="81-90"><?= lang('Hr.score81to90') ?></option>
                                        <option value="71-80"><?= lang('Hr.score71to80') ?></option>
                                        <option value="61-70"><?= lang('Hr.score61to70') ?></option>
                                        <option value="51-60"><?= lang('Hr.score51to60') ?></option>
                                        <option value="41-50"><?= lang('Hr.score41to50') ?></option>
                                        <option value="31-40"><?= lang('Hr.score31to40') ?></option>
                                        <option value="21-30"><?= lang('Hr.score21to30') ?></option>
                                        <option value="11-20"><?= lang('Hr.score11to20') ?></option>
                                        <option value="1-10"><?= lang('Hr.score1to10') ?></option>
                                    </select>
                                </div>
                            </div>
                            <div class="d-flex justify-content-end gap-2 p-2">
                                <button id="clear-filters-button" class="btn btn-light rounded-pill"><?= lang('Hr.clearFilters') ?></button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle" id="departments-table">
            <thead>
                <tr>
                    <th class="px-3 py-2"><?= lang('Hr.department') ?></th>
                     <th class="px-3 py-2 text-center"><?= lang('Hr.score') ?></th>
                    <th class="px-3 py-2"><?= lang('Hr.status') ?></th>
                    <th class="px-3 py-2 text-end"><?= lang('Hr.actions') ?></th>
                </tr>
            </thead>
            <tbody class="p-2">
                <?php foreach ($assignments as $assignment): ?>
                    <?php
                        $score = $score = is_numeric($assignment->total_score) ? min(100, max(0, (float)$assignment->total_score)) : 0;
                        $angle = $score * 3.6;
                        $scoreColor = '#35dc5fff';
                    ?>
                    <tr data-status="<?= esc($assignment->status) ?>" data-score="<?= esc($score) ?>">
                        <td class="px-3 py-2">
                            <div class="fw-bold text-dark"><?= esc($assignment->department_name) ?></div>
                            <div class="small text-muted">
                                <i data-lucide="briefcase" class="me-1" style="width:12px"></i> <?= lang('Hr.head') ?>: <?= esc($assignment->employee_first_name . ' ' . $assignment->employee_last_name) ?>
                            </div>
                            <div class="small text-muted">
                                <i data-lucide="shield" class="me-1" style="width:12px"></i> <?= lang('Hr.supervisor') ?>: <?= esc($assignment->supervisor_first_name) ?>
                            </div>
                        </td>
                       
                        <td class="px-3 py-2 text-center">
                            <?php if ($assignment->total_score !== null && is_numeric($assignment->total_score)): ?>
                                <div class="d-inline-flex justify-content-center align-items-center rounded-circle" style="width: 50px; height: 50px; background: conic-gradient(<?= $scoreColor ?> <?= $angle ?>deg, #e9ecef 0deg);">
                                    <div class="d-flex justify-content-center align-items-center rounded-circle bg-white" style="width: 40px; height: 40px;">
                                        <span class="fw-bold" style="color: <?= $scoreColor ?>; font-size: 0.8rem;"><?= round($score) ?>%</span>
                                    </div>
                                </div>
                            <?php else: ?>
                                <span class="fw-bold text-primary fs-5"><?= lang('Hr.notAvailable') ?></span>
                            <?php endif; ?>
                        </td>
                        <td class="px-3 py-2">
                            <span class="badge rounded-pill bg-soft-<?= match($assignment->status) {
                                'active', 'completed' => 'success',
                                'assigned' => 'primary',
                                'draft' => 'secondary',
                                'in_review' => 'warning',
                                'rejected' => 'danger',
                                default => 'secondary'
                            } ?>"><?= lang('Hr.status' . str_replace('_', '', ucwords($assignment->status, '_'))) ?></span>
                        </td>
                        <td class="text-end px-3 py-2">
                            <div class="dropdown">
                                <button class="btn btn-sm btn-light dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="fas fa-ellipsis-v"></i>
                                </button>
                                <ul class="dropdown-menu">
                                    <li>
                                        <?php if(!empty($assignment->department_hash_id)): ?>
                                            <?php if(!empty($performance->hash_id)): ?>
                                                <a href="<?= url_to('performance-showDepartmentCEO',$assignment->department_hash_id,$performance->hash_id) ?>"
                                                    class="dropdown-item">
                                                    <i class="fas fa-eye me-2"></i>
                                                    <?= lang('Hr.view') ?>
                                                </a>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                    </li>
                                </ul>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
</x-admin-box>
<!-- JavaScript for Search + DataTables -->
<script>
    $(document).ready(function() {
        const table = $('#departments-table').DataTable({
            "searching": true,
            "dom": 'lrtip',
            "responsive": true,
            "autoWidth": false
        });
        // Search filter
        $('#search-filter').on('keyup', function() {
            table.search(this.value).draw();
        });
        // Status filter
        $('#status-filter').on('change', function() {
            const status = $(this).val();
            $.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {
                if (!status) return true;
                const rowStatus = $(table.row(dataIndex).node()).attr('data-status');
                return rowStatus === status;
            });
            table.draw();
            $.fn.dataTable.ext.search.pop();
        });
        // Score filter
        $('#score-filter').on('change', function() {
            const range = $(this).val();
            $.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {
                if (!range) return true;
                const score = parseFloat($(table.row(dataIndex).node()).attr('data-score')) || 0;
                const [min, max] = range.split('-').map(Number);
                return score >= min && score <= max;
            });
            table.draw();
            $.fn.dataTable.ext.search.pop();
        });
        // Correct selectors
        const filterToggleButton = $('#filter-toggle-button');
        const filterPanel = $('#filter-panel');
        const clearButton = $('#clear-filters-button');
        // Toggle filter panel
        const toggleFilterPanel = () => {
            filterPanel.toggleClass('d-none');
        };
        // Toggle on button click
        filterToggleButton.on('click', function(event) {
            event.stopPropagation();
            toggleFilterPanel();
        });
        // Clear filters
        clearButton.on('click', function() {
            $('#search-filter').val('');
            $('#status-filter').val('');
            $('#score-filter').val('');
            $.fn.dataTable.ext.search.length = 0;
            table.search('').columns().search('').draw();
            toggleFilterPanel();
        });
        // Close panel if clicking outside
        $(document).on('click', function(event) {
            if (!filterPanel.hasClass('d-none') &&
                !filterPanel.is(event.target) &&
                filterPanel.has(event.target).length === 0 &&
                !filterToggleButton.is(event.target) &&
                filterToggleButton.has(event.target).length === 0) {
                toggleFilterPanel();
            }
        });
    });
</script>
<!-- Load Libraries -->
<script src="https://www.gstatic.com/charts/loader.js"></script>
<script>
    lucide.createIcons();
    // Google Charts
    google.charts.load('current', {packages: ['corechart', 'bar']});
    google.charts.setOnLoadCallback(drawCharts);
    function drawCharts() {
        // Donut Chart
        new google.visualization.PieChart(document.getElementById('donut_chart'))
            .draw(google.visualization.arrayToDataTable(<?= json_encode($chartData['donut']) ?>), {
                pieHole: 0.4,
                colors: ['#28a745', '#ffc107', '#0d6efd', '#6c757d', '#dc3545'],
                legend: {position: 'right'},
                chartArea: {width: '85%', height: '80%'}
            });
        // Score Chart
        new google.charts.Bar(document.getElementById('score_chart'))
            .draw(google.visualization.arrayToDataTable(<?= json_encode($chartData['score']) ?>),
                  google.charts.Bar.convertOptions({colors: ['#0d6efd'], legend: {position: 'none'}}));
        // Goals Chart
        new google.charts.Bar(document.getElementById('goals_chart'))
            .draw(google.visualization.arrayToDataTable(<?= json_encode($chartData['goals']) ?>),
                  google.charts.Bar.convertOptions({colors: ['#198754'], legend: {position: 'none'}}));

            // Achieved vs Target Bar Chart
            new google.charts.Bar(document.getElementById('achieved_chart'))
                .draw(google.visualization.arrayToDataTable([
                    ['Category', 'Percentage'],
                    ['Achieved', <?= $totalAvarageScore ?>],
                    ['Target', <?= $performanceWeigth ?>]
                ]),
                google.charts.Bar.convertOptions({
                    colors: ['#ffc107', '#ffc107'], // Green for Achieved, Yellow for Target
                    legend: {position: 'none'},
                    chartArea: {width: '70%', height: '80%'},
                    hAxis: {
                        title: 'Percentage (%)',
                        minValue: 0,
                        maxValue: 100
                    },
                    vAxis: {
                        title: 'Target'
                    }
                }));



        // Avg Chart (now Top by Rating)
        // Rating Chart - Horizontal bars, no numeric axis, text annotation only
        new google.charts.Bar(document.getElementById('avg_chart'))
            .draw(google.visualization.arrayToDataTable(<?= json_encode($chartData['avg']) ?>),
                  google.charts.Bar.convertOptions({
                      bars: 'horizontal',
                      colors: ['#6f42c1'],
                      legend: {position: 'none'},
                      hAxis: {
                          minValue: 0,
                          maxValue: 6,
                          ticks: [],
                          textPosition: 'none',
                          gridlines: {color: 'transparent'},
                          baselineColor: 'transparent'
                      },
                      vAxis: {
                          textStyle: {fontSize: 12}
                      },
                      annotations: {
                          alwaysOutside: true,
                          textStyle: {fontSize: 14, bold: true, color: '#333', auraColor: '#fff'}
                      },
                      chartArea: {width: '70%', height: '85%'}
                  }));
   
        }
</script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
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

    // === Filter Logic ===
    const filterSelect = document.getElementById('filterChart');
    const startDateInput = document.getElementById('start_date');
    const endDateInput = document.getElementById('end_date');
    const applyButton = document.getElementById('applyFilter');
    const periodLabel = document.getElementById('period-label');
    const dateInputsContainer = startDateInput.closest('.d-flex');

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
            window.location.href = '?filter=' + this.value;
        }
    });

    // Apply custom date range
    applyButton.addEventListener('click', function() {
        const start = startDateInput.value;
        const end = endDateInput.value;

        if (!start || !end) {
            alert('<?= lang('Hr.alertSelectBothDates') ?>');
            return;
        }

        if (new Date(start) > new Date(end)) {
            alert('<?= lang('Hr.alertStartDateBeforeEnd') ?>');
            return;
        }

        window.location.href = '?filter=custom&start_date=' + start + '&end_date=' + end;
    });

    // Set initial visibility based on current filter
    if (filterSelect.value === 'custom') {
        dateInputsContainer.style.display = 'flex';
    }
});
</script>
<?php $this->endSection() ?>