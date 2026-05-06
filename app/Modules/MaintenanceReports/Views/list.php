<?php $this->extend('master'); ?>

<?php $this->section('main'); ?>

    <style>
       /* body { font-family: Arial, sans-serif; margin: 20px; }
        .container { width: 80%; margin: auto; }
        h1 { text-align: center; }*/

        #maintenance_costs_over_time_line_chart, 
        #number_of_maintenance_requests_over_time_line_chart { width: 100%; height: 450px; } /* Still set a fixed height for the chart */
        .date-range { text-align: center; margin-bottom: 20px; color: #555; }
        .filter-options { margin-top: 15px; }
        .filter-options select { padding: 8px; border-radius: 4px; border: 1px solid #ccc; }
        .filter-options button { padding: 8px 15px; background-color: #4CAF50; color: white; border: none; border-radius: 4px; cursor: pointer; }
        .filter-options button:hover { background-color: #45a049; }
        #maintenance_cost_distribution_by_maintenance_status_by_cost_donut_chart,
        #maintenance_cost_distribution_by_mechanic_by_cost_donut_chart,
        #maintenance_cost_distribution_by_vehicle_age_group_donut_chart {
            width: 100%;
            height: 420px;
            margin: auto;
        }

        .filter-form {
            text-align: center;
            margin-bottom: 30px;
            display: flex;
            justify-content: left;
            flex-wrap: wrap;
            gap: 15px;
        }
        .filter-form div {
            display: flex;
            align-items: center;
        }
        .filter-form label {
            margin-right: 8px;
            font-weight: bold;
        }
        .filter-form input[type="text"],
        .filter-form select { /* Added select for dropdown */
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 4px;
            min-width: 150px;
        }
        .filter-form button {
            padding: 8px 20px;
            background-color: #FF5722; /* Material Deep Orange */
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            transition: background-color 0.3s ease;
        }
        .filter-form button:hover {
            background-color: #E64A19; /* Darker Deep Orange */
        }
    </style>

<?php $this->section('scripts') ?>
<script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>

<script>
        
        google.charts.load('current', {'packages':['line']});
        google.charts.load('current', {'packages':['bar']});
        google.charts.load('current', {'packages':['corechart']});

        google.charts.setOnLoadCallback(drawMonthlyMaintenanceCostsChart);
        google.charts.setOnLoadCallback(drawNumberOfMaintenanceRequestsOverTimeChart);
        google.charts.setOnLoadCallback(drawVehicleDowntimeHoursOverTimeChart);
        google.charts.setOnLoadCallback(drawTop5VehiclesByMaintenanceCostChart);
        google.charts.setOnLoadCallback(drawtop5MechanicsByCompletedRequestsChart);
        google.charts.setOnLoadCallback(drawMaintenanceStatusDistributionChart);
        google.charts.setOnLoadCallback(drawMaintenanceCostDistributionByMechanicChart);
        google.charts.setOnLoadCallback(drawMaintenanceCostDistributionByMaintenanceStatusByCostChart);
        google.charts.setOnLoadCallback(drawMaintenanceCostDistributionByVehicleAgeGroupByYearChart);

        function drawMonthlyMaintenanceCostsChart() {
            var chartData = JSON.parse('<?= $maintenanceCostsOverTimeChartData ?>');
            var data = google.visualization.arrayToDataTable(chartData);

            var options = {
                chart: {
                    title: '<?= lang('MaintenanceReports.monthlyMaintenanceCosts') ?>',
                    subtitle: '<?= lang('MaintenanceReports.totalCostForServiceAndPartsOverTime') ?>'
                },
                legend: { position: "none" },
                hAxis: {
                    title: '<?= lang('MaintenanceReports.month') ?>',
                    
                },
                vAxis: {
                    title: '<?= lang('MaintenanceReports.totalCost') ?>',
                    minValue: 0
                },
                
                series: {
                    0: { color: '#3366CC' }
                }
            };
            
            var chart = new google.charts.Line(document.getElementById('maintenance_costs_over_time_line_chart'));
            chart.draw(data, google.charts.Line.convertOptions(options)); // convertOptions is important!
        }

        // numberOfMaintenanceRequestsOverTime
        function drawNumberOfMaintenanceRequestsOverTimeChart() {
            var chartData = JSON.parse('<?= $numberOfMaintenanceRequestsOverTimeData ?>');
            var data = google.visualization.arrayToDataTable(chartData);

            var options = {
                chart: {
                    title: '<?= esc($numberOfMaintenanceRequestsOverTimeTitle) ?>',
                    // Corrected subtitle to display "All" or "In Progress" nicely
                    subtitle: '<?= esc($numberOfMaintenanceRequestsOverTimeSubtitle) ?>'
                },
                legend: { position: "none" },
                hAxis: {
                    title: '<?= lang('MaintenanceReports.month') ?>',
                },
                vAxis: {
                    title: '<?= lang('MaintenanceReports.numberOfRequests') ?>',
                    minValue: 0,
                    format: '0'
                },
                series: {
                    0: { color: '#3366CC' }
                }
            };

            var chart = new google.charts.Line(document.getElementById('number_of_maintenance_requests_over_time_line_chart'));
            chart.draw(data, google.charts.Line.convertOptions(options));
        }


        // Vehicle downtime hours over time
        function drawVehicleDowntimeHoursOverTimeChart() {
            var chartData = JSON.parse('<?= $vehicleDowntimeHoursOverTimeChartData ?>');
            var data = google.visualization.arrayToDataTable(chartData);

            var options = {
                chart: {
                    title: ' '                    
                },
                legend: { position: "none" },
                hAxis: {
                    title: '<?= lang('MaintenanceReports.month') ?>',
                },
                vAxis: {
                    title: '<?= lang('MaintenanceReports.totalNetDowntimeHours') ?>',
                    minValue: 0,
                    format: '0' // Downtime hours can be integers
                },
                series: {
                    0: { color: '#B71C1C' } // A distinct color (Dark Red)
                }
            };

            var chart = new google.charts.Line(document.getElementById('vehicle_downtime_hours_over_time_line_chart'));
            chart.draw(data, google.charts.Line.convertOptions(options));
        } 


        // top5VehiclesByMaintenanceCost
        function drawTop5VehiclesByMaintenanceCostChart() {
            var data = google.visualization.arrayToDataTable(
                <?= $top5VehiclesByMaintenanceCostChartData ?>
            );
        
            var options = {
                chart: {
                    title: '<?= lang('MaintenanceReports.totalServicesAndPartsCostsForMostExpensiveVehicles') ?>',
                    
                },
                
                bars: 'vertical',
                vAxis: {
                    title: '<?= lang('MaintenanceReports.totalMaintenanceCost') ?>',
                    minValue: 0
                },
                hAxis: {
                    title: '<?= lang('MaintenanceReports.vehicle') ?>', 
                    // Horizontal axis for vehicle names
                    // Material charts often have auto-adjusting text, but can be configured if needed
                },
                legend: { position: 'none' }, // Hide legend as it's a single series
                series: {
                    0: { color: '#B71C1C' } // A distinct Material Design color (Teal)
                }
            };

            // *** KEY CHANGE HERE: Use google.charts.Bar for Material charts ***
            // And important: Use google.charts.Bar.convertOptions(options)
            var chart = new google.charts.Bar(document.getElementById('top_5_vehicles_by_maintenance_cost_column_chart'));
            chart.draw(data, google.charts.Bar.convertOptions(options));
            
        }   

        // Top 5 mechanics by completed requests
        function drawtop5MechanicsByCompletedRequestsChart() {
            var data = google.visualization.arrayToDataTable(
                <?= $top5MechanicsByCompletedRequestsChartData ?>
            );

            var options = {

                chart: {
                    title: ' '
                    
                },                
                bars: 'vertical', // Make it a vertical column chart
                vAxis: {
                    title: '<?= lang('MaintenanceReports.numberOfRequests') ?>', // Vertical axis for count
                    minValue: 0,
                    format: '0' // Ensure integer labels for count
                },
                hAxis: {
                    title: '<?= lang('MaintenanceReports.mechanic') ?>', // Horizontal axis for mechanic names
                },
                legend: { position: 'none' }, // Hide legend as it's a single series
                series: {
                    0: { color: '#3366CC' } // Google Blue (#3366CC)
                }
            };

            var chart = new google.charts.Bar(document.getElementById('top_5_mechanics_by_completed_requests_column_chart'));
            chart.draw(data, google.charts.Bar.convertOptions(options));
        }    

        // 
        function drawMaintenanceStatusDistributionChart() {
            var data = google.visualization.arrayToDataTable(
                <?= $maintenanceStatusDistributionChartData ?>
            );

            var options = {
                chart: {
                    title: ' '
                    
                },
                bars: 'vertical', // Make it a vertical column chart
                vAxis: {
                    title: '<?= lang('MaintenanceReports.numberOfRequests') ?>',
                    minValue: 0,
                    format: '0' // Ensure integer labels for count
                },
                hAxis: {
                    title: 'Maintenance status',
                },
                legend: { position: 'none' }, // No legend needed for single series categorical data with auto colors
                // No 'series' color explicitly defined here, letting Google Charts choose distinct colors for each bar
                series: {
                    0: { color: '#3366CC' } // Google Blue (#3366CC)
                }
            };

            var chart = new google.charts.Bar(document.getElementById('maintenance_status_distribution_column_chart'));
            chart.draw(data, google.charts.Bar.convertOptions(options));
        }      

        // Maintenance cost distribution by mechanic
        function drawMaintenanceCostDistributionByMechanicChart() {
            var data = google.visualization.arrayToDataTable(
                <?php echo $maintenanceCostDistributionByMechanicChartData; ?>
            );

            var options = {
                title: '',
                pieHole: 0.4, // Optional: Makes it a donut chart (0 for full pie)
                pieSliceText: 'percentage',
                width: '100%',
                height: '100%',
                chartArea: { left: '10%', top: '10%', width: '90%', height: '70%' }  
                
            };

            var chart = new google.visualization.PieChart(document.getElementById('maintenance_cost_distribution_by_mechanic_by_cost_donut_chart'));
            chart.draw(data, options);
        }

        $(window).resize(function(){
          drawMaintenanceCostDistributionByMechanicChart();
        });

       
        // Maintenance cost distribution by status (by cost)
        // maintenance_cost_distribution_by_maintenance_status_by_cost_donut_chart
        function drawMaintenanceCostDistributionByMaintenanceStatusByCostChart() {
            var data = google.visualization.arrayToDataTable(
                <?php echo $costDistributionByMaintenanceStatusByCostChartData; ?>
            );

            var options = {
                title: '',
                is3D: false,
                pieHole: 0.4,
                pieSliceText: 'percentage',
                width: '100%',
                height: '100%',
                chartArea: { left: '10%', top: '10%', width: '90%', height: '70%' }                
            };

            var chart = new google.visualization.PieChart(document.getElementById('maintenance_cost_distribution_by_maintenance_status_by_cost_donut_chart'));
            chart.draw(data, options);
        }

        $(window).resize(function(){
          drawMaintenanceCostDistributionByMaintenanceStatusByCostChart();
        });


         function drawMaintenanceCostDistributionByVehicleAgeGroupByYearChart() {
            var data = google.visualization.arrayToDataTable(
                <?= $costDistributionByVehicleAgeGroupByYearChartData ?>
            );

            var options = {
                title: '',
                is3D: false,
                pieHole: 0.4, // Donut chart
                width: '100%',
                height: '100%',
                chartArea: { left: '10%', top: '10%', width: '90%', height: '70%' }
                };

            var chart = new google.visualization.PieChart(document.getElementById('maintenance_cost_distribution_by_vehicle_age_group_donut_chart'));
            chart.draw(data, options);
        }

        // 
        function applyStatusFilter() {
            var status = document.getElementById('statusFilter').value;
            window.location.href = '<?= site_url(ADMIN_AREA . '/reports/maintenance') ?>?status=' + status;
        }

    </script>

<?php $this->endSection() ?>

<x-page-head>
<div class="row align-items-center mb-4">
    <div class="col">
        
        <h2><?= lang('MaintenanceReports.pageTitle') ?></h2>
    </div>
    <div class="col-auto">
        <form action="<?= site_url(ADMIN_AREA . '/reports/maintenance') ?>" method="get">
            <div class="input-group">
                <span class="input-group-text"><i class="fa-solid fa-calendar"></i></span>
                <input type="text" class="form-control" name="start_date" id="start_date" placeholder="Start date" required value="<?= old('start_date', $startDate ?? '') ?>">
                <span class="input-group-text">to</span>
                <input type="text" class="form-control" name="end_date" id="end_date" placeholder="End date" required value="<?= old('end_date', $endDate ?? '') ?>">
                <button type="submit" class="btn btn-primary"><i class="fa-solid fa-chart-line"></i> <?= lang('MaintenanceReports.generateReport') ?></button>
            </div>
        </form>
    </div>
</div>

</x-page-head>

<div class="row mb-3 d-none3">

<div class="col-12 col-lg-6 col-xl mb-3">
<div class="card border rounded-3 shadow-sm">
<div class="card-body">
<h6 class="card-title">Requests  
<br><span class="card-subtitle font-weight-light text-sm">Past 7 days</span>  
<br>
<span class="h2"><?= short_number($past7DaysCount) ?></span>
</h6>
</div>
</div>
</div>

<div class="col-12 col-lg-6 col-xl mb-3">
<div class="card border rounded-3 shadow-sm">
<div class="card-body">
<h6 class="card-title mb-1">Requests 
<br>
<span class="font-weight-light text-sm">Past 30 days</span>
<br>
<span class="h2"><?= short_number($past30DaysCount) ?></span>
</h6>
</div>
</div>
</div>

<div class="col-12 col-lg-6 col-xl mb-3">
<div class="card border rounded-3 shadow-sm">
<div class="card-body">
<h6 class="card-title mb-1">Requests Vs Completed
<br>
<span class="font-weight-light text-sm"><?= esc($rangeLabel) ?> (<?= $startDate ?> to <?= $endDate ?>)</span>
<br/>
<span class="h2">
<span data-bs-toggle="tooltip" data-bs-title="Requests"><?= short_number($past90DaysCountAllStatus) ?></span> <?= lang('MaintenanceReports.verticalBar') ?> <span data-bs-toggle="tooltip" data-bs-title="Completed"><?= short_number($past90DaysCountCompletedStatus) ?></span>
</span>
</h6>
</div>
</div>
</div>

</div>

<div class="row">
<!-- Line Google Chart -->
<div class="col-12 col-lg-7">
<div class="bg-white p-2 p-sm-4 mb-4 border rounded-3 shadow-sm">
<h5><i class="fas fa-chart-line fa-fw mr-1"></i> <?= lang('MaintenanceReports.maintenanceCostsOverTime') ?> (<?= esc($rangeLabel) ?>)</h5>
<div class="d-md-flex">
<div class="p-1 flex-fill" style="overflow: hidden">              
<div id="maintenance_costs_over_time_line_chart"></div>
</div>
</div>
</div>

</div>

<div class="col-12 col-lg-5">
<x-admin-box>
<h5><i class="fas fa-chart-line fa-fw mr-1"></i> <?= lang('MaintenanceReports.numberOfMaintenanceRequestsOverTime') ?> (<?= esc($rangeLabel) ?>)</h5>

<div class="filter-options d-none">
            <label for="statusFilter">Filter by status:</label>
            <select id="statusFilter" onchange="applyStatusFilter()">
                <option value="all" <?= ($statusFilter === 'all') ? 'selected' : '' ?>>All requests</option>
                <option value="requested" <?= ($statusFilter === 'requested') ? 'selected' : '' ?>>Requested</option>
                <option value="in_progress" <?= ($statusFilter === 'in_progress') ? 'selected' : '' ?>>In progress</option>
                <option value="completed" <?= ($statusFilter === 'completed') ? 'selected' : '' ?>>Completed</option>
                <option value="cancelled" <?= ($statusFilter === 'cancelled') ? 'selected' : '' ?>>Cancelled</option>
            </select>
</div>

<div class="d-md-flex">
<div class="p-1 flex-fill" style="overflow: hidden">              
<div id="number_of_maintenance_requests_over_time_line_chart"></div>
</div>
</div>
</x-admin-box>
</div>

<div class="col-12 col-lg-7">
<x-admin-box>
<h5><i class="fas fa-chart-line fa-fw mr-1"></i> <?= lang('MaintenanceReports.netVehicleDowntimeHours') ?> (<?= esc($rangeLabel) ?>)</h5>
<p><?= esc($rangeLabel) ?> (<?= $startDate ?> to <?= $endDate ?>)</p>
<div class="d-md-flex">
<div class="p-1 flex-fill" style="overflow: hidden">              
<div id="vehicle_downtime_hours_over_time_line_chart" style="min-height: 450px; width: 100%;"></div>
</div>
</div>
</x-admin-box>

</div>

<div class="col-12 col-lg-5">
<x-admin-box>
<h5><i class="fas fa-chart-column fa-fw mr-1"></i> <?= lang('MaintenanceReports.top5VehiclesByMaintenanceCost') ?></h5>
<div><?= esc($rangeLabel) ?> (<?= $startDate ?> to <?= $endDate ?>)</div>
<div class="d-md-flex">
<div class="p-1 flex-fill" style="overflow: hidden">              
<div id="top_5_vehicles_by_maintenance_cost_column_chart" style="min-height: 470px; width: 100%;"></div>
</div>
</div>
</x-admin-box>
</div>

<!-- Column Google Chart (Vertical Bar Chart) -->
<div class="col-12 col-lg-7">
<x-admin-box>
<h5><i class="fas fa-chart-column fa-fw mr-1"></i> <?= esc($top5MechanicsByCompletedRequestsTitle) ?></h5>
<p><?= esc($rangeLabel) ?> (<?= $startDate ?> to <?= $endDate ?>)</p>
<div class="d-md-flex">
<div class="p-1 flex-fill" style="overflow: hidden">              
<div id="top_5_mechanics_by_completed_requests_column_chart" style="min-height: 450px; width: 100%;"></div>
<?php if (empty($top5MechanicsByCompletedRequestsChartData)): ?>
        <p style="text-align: center; margin-top: 20px;">No completed requests data available for the selected date range to display the chart.</p>
    <?php endif; ?>
</div>
</div>
</x-admin-box>
</div>

<div class="col-12 col-lg-5">
<x-admin-box>
<h5><i class="fas fa-chart-pie fa-fw mr-1"></i> <?= esc($maintenanceCostDistributionByMechanicTitle) ?></h5>
<p><?= esc($rangeLabel) ?> (<?= $startDate ?> to <?= $endDate ?>)</p>
<div id="maintenance_cost_distribution_by_mechanic_by_cost_donut_chart" style="min-height: 460px; width: 100%;"></div>
</x-admin-box>
</div>

<!-- Pie Google Chart -->
<div class="col-12 col-lg-4">
<x-admin-box>
<h5><i class="fas fa-chart-pie fa-fw mr-1"></i> <?= lang('MaintenanceReports.maintenanceCostDistributionByMaintenanceStatusByCost') ?></h5>
<p><?= esc($rangeLabel) ?> (<?= $startDate ?> to <?= $endDate ?>)</p>
<div id="maintenance_cost_distribution_by_maintenance_status_by_cost_donut_chart"></div>  
</x-admin-box>
</div>

<div class="col-12 col-lg-4">
<x-admin-box>
<h5><i class="fas fa-chart-pie fa-fw mr-1"></i> <?= lang('MaintenanceReports.maintenanceCostDistributionByVehicleAgeGroupByYear') ?></h5>
<p><?= esc($rangeLabel) ?> (<?= $startDate ?> to <?= $endDate ?>)</p>
<div id="maintenance_cost_distribution_by_vehicle_age_group_donut_chart"></div>                        
</x-admin-box>
</div>

<div class="col-12 col-lg-4">
<x-admin-box>
<h5><i class="fas fa-chart-column fa-fw mr-1"></i> <?= lang('MaintenanceReports.maintenanceStatusDistribution') ?></h5>
<p><?= esc($rangeLabel) ?> (<?= $startDate ?> to <?= $endDate ?>)</p>
<div id="maintenance_status_distribution_column_chart" style="min-height: 420px; width: 100%;"></div>
</x-admin-box>
</div>

<div class="col-12 col-lg-6">
<x-admin-box>

<h5><i class="fas fa-table fa-fw mr-1"></i> <?= lang('MaintenanceReports.currentOpenMaintenanceRequests') ?></h5>
<p><?= esc($rangeLabel) ?> (<?= $startDate ?> to <?= $endDate ?>)</p>

<div class="row mb-2">

<div class="col-md-4">
<label for="assigned_mechanic_id"><?= lang('MaintenanceReports.assignedMechanicLabel') ?></label>
<select id="assigned_mechanic_id" name="assigned_mechanic_id" class="form-select">
<option value=""><?= lang('MaintenanceReports.allMechanics') ?></option>
<option value="Unassigned">Unassigned</option>
<?php foreach ($mechanics as $mechanic): ?>
<option value="<?= esc($mechanic['first_name'] . ' ' . $mechanic['last_name']) ?>">
<?= esc(mb_strtoupper(mb_strtolower($mechanic['first_name'])) . ' ' . mb_strtoupper(mb_strtolower($mechanic['last_name']))) ?>
</option>
<?php endforeach; ?>

</select>
</div>
</div>

<div class="table-responsive">

<?php if (empty($openRequests)): ?>
        <p class="no-data"><?= lang('MaintenanceReports.noOpenRequestsFound') ?></p>
    <?php else: ?>
        <table class="table table-hover table-sm nowrap" id="open_maintenance_requests_table">
            <thead>
                <tr>
                    <th><?= lang('MaintenanceReports.tableHeaderRequestOrderNum') ?></th>
                    <th><?= lang('MaintenanceReports.tableHeaderRequestDate') ?></th>
                    <th><?= lang('MaintenanceReports.tableHeaderRequestType') ?></th>
                    <th><?= lang('MaintenanceReports.tableHeaderRequestSeverity') ?></th>
                    <th><?= lang('MaintenanceReports.tableHeaderProblemDesc') ?></th>
                    <th><?= lang('MaintenanceReports.tableHeaderRequestStatus') ?></th>
                    <th><?= lang('MaintenanceReports.tableHeaderRequestStartDate') ?></th>
                    <th><?= lang('MaintenanceReports.tableHeaderRequestCreatedAt') ?></th>
                    <th><?= lang('MaintenanceReports.tableHeaderPlateNumber') ?></th>
                    <th><?= lang('MaintenanceReports.tableHeaderBrand') ?></th>
                    <th><?= lang('MaintenanceReports.tableHeaderModel') ?></th>
                    <th><?= lang('MaintenanceReports.tableHeaderYear') ?></th>
                    <th><?= lang('MaintenanceReports.tableHeaderAssignedMechanic') ?></th>
                    <th><?= lang('MaintenanceReports.tableHeaderReportedBy') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($openRequests as $request): ?>
                    <tr>
                        <td><?= esc($request['order_number'] ?? lang('MaintenanceReports.notApplicable')) ?></td>
                        <td><?= esc($request['requested_date'] ?? lang('MaintenanceReports.notApplicable')) ?></td>
                        <td><?= esc(ucwords(str_replace('_', ' ', $request['request_type'] ?? lang('MaintenanceReports.notApplicable')))) ?></td>
                        <td><?= esc(ucwords(str_replace('_', ' ', $request['severity'] ?? lang('MaintenanceReports.notApplicable')))) ?></td>
                        <td><?= esc($request['problem_description'] ?? lang('MaintenanceReports.notApplicable')) ?></td>
                        <td><?= esc(ucwords(str_replace('_', ' ', $request['request_status'] ?? lang('MaintenanceReports.notApplicable')))) ?></td>
                        <td><?= esc($request['start_date'] ?? lang('MaintenanceReports.notAvailable')) ?></td>
                        <td><?= esc($request['request_created_at'] ?? lang('MaintenanceReports.notApplicable')) ?></td>
                        <td><?= esc($request['plate_number'] ?? lang('MaintenanceReports.notApplicable')) ?></td>
                        <td><?= esc($request['vehicle_brand'] ?? lang('MaintenanceReports.notApplicable')) ?></td>
                        <td><?= esc($request['vehicle_model'] ?? lang('MaintenanceReports.notApplicable')) ?></td>
                        <td><?= esc($request['vehicle_year'] ?? lang('MaintenanceReports.notApplicable')) ?></td>
                        <td><?= esc($request['assigned_mechanic_name'] ?? lang('MaintenanceReports.unassigned')) ?></td>
                        <td><?= esc($request['reported_by_name'] ?? lang('MaintenanceReports.notApplicable')) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

</div>
</x-admin-box>
</div>

<div class="col-12 col-lg-6">
<x-admin-box>
<h5><i class="fas fa-table fa-fw mr-1"></i> <?= lang('MaintenanceReports.overdueMaintenanceRequests') ?></h5>
<p> </p>

<div class="row mb-2">

<div class="col-md-4">
<label for="overdue_assigned_mechanic_id"><?= lang('MaintenanceReports.assignedMechanicLabel') ?></label>
<select id="overdue_assigned_mechanic_id" name="overdue_assigned_mechanic_id" class="form-select">
<option value=""><?= lang('MaintenanceReports.allMechanics') ?></option>
<option value="Unassigned">Unassigned</option>
<?php foreach ($mechanics as $mechanic): ?>
<option value="<?= esc($mechanic['first_name'] . ' ' . $mechanic['last_name']) ?>">
<?= esc(mb_strtoupper(mb_strtolower($mechanic['first_name'])) . ' ' . mb_strtoupper(mb_strtolower($mechanic['last_name']))) ?>
</option>
<?php endforeach; ?>

</select>
</div>
</div>

<div class="table-responsive">

<?php if (empty($overdueRequests)): ?>
        <p class="no-data"><?= lang('MaintenanceReports.noOverdueRequestsFound') ?></p>
    <?php else: ?>
        <table class="table table-hover table-sm nowrap" id="overdue_maintenance_requests_table">
            <thead>
                <tr>
                    <th><?= lang('MaintenanceReports.tableHeaderRequestOrderNum') ?></th>
                    <th><?= lang('MaintenanceReports.tableHeaderRequestDate') ?></th>
                    <th><?= lang('MaintenanceReports.tableHeaderRequestType') ?></th>
                    <th><?= lang('MaintenanceReports.tableHeaderRequestSeverity') ?></th>
                    <th><?= lang('MaintenanceReports.tableHeaderProblemDesc') ?></th>
                    <th><?= lang('MaintenanceReports.tableHeaderRequestStatus') ?></th>
                    <th><?= lang('MaintenanceReports.tableHeaderRequestStartDate') ?></th>
                    <th><?= lang('MaintenanceReports.tableHeaderRequestEndDate') ?></th> 
                    <th><?= lang('MaintenanceReports.tableHeaderRequestCreatedAt') ?></th>
                    <th><?= lang('MaintenanceReports.tableHeaderPlateNumber') ?></th>
                    <th><?= lang('MaintenanceReports.tableHeaderBrand') ?></th>
                    <th><?= lang('MaintenanceReports.tableHeaderModel') ?></th>
                    <th><?= lang('MaintenanceReports.tableHeaderYear') ?></th>
                    <th><?= lang('MaintenanceReports.tableHeaderAssignedMechanic') ?></th>
                    <th><?= lang('MaintenanceReports.tableHeaderReportedBy') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($overdueRequests as $request): ?>
                    <tr>
                        <td><?= esc($request['order_number'] ?? lang('MaintenanceReports.notApplicable')) ?></td>
                        <td><?= esc($request['requested_date'] ?? lang('MaintenanceReports.notApplicable')) ?></td>
                        <td><?= esc(ucwords(str_replace('_', ' ', $request['request_type'] ?? lang('MaintenanceReports.notApplicable')))) ?></td>
                        <td><?= esc(ucwords(str_replace('_', ' ', $request['severity'] ?? lang('MaintenanceReports.notApplicable')))) ?></td>
                        <td><?= esc($request['problem_description'] ?? lang('MaintenanceReports.notApplicable')) ?></td>
                        <td><?= esc(ucwords(str_replace('_', ' ', $request['request_status'] ?? lang('MaintenanceReports.notApplicable')))) ?></td>
                        <td><?= esc($request['start_date'] ?? lang('MaintenanceReports.notAvailable')) ?></td>
                        <td><?= esc($request['end_date'] ?? lang('MaintenanceReports.notAvailable')) ?></td>
                        <td><?= esc($request['request_created_at'] ?? lang('MaintenanceReports.notApplicable')) ?></td>
                        <td><?= esc($request['plate_number'] ?? lang('MaintenanceReports.notApplicable')) ?></td>
                        <td><?= esc($request['vehicle_brand'] ?? lang('MaintenanceReports.notApplicable')) ?></td>
                        <td><?= esc($request['vehicle_model'] ?? lang('MaintenanceReports.notApplicable')) ?></td>
                        <td><?= esc($request['vehicle_year'] ?? lang('MaintenanceReports.notApplicable')) ?></td>
                        <td><?= esc($request['assigned_mechanic_name'] ?? lang('MaintenanceReports.unassigned')) ?></td>
                        <td><?= esc($request['reported_by_name'] ?? lang('MaintenanceReports.notApplicable')) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

</div>

</x-admin-box>
</div>
</div>

<!-- Vehicle Downtime Analysis table -->

<div class="card">
    <div class="card-header">
        <h4>Vehicle Downtime Analysis</h4>
        <p class="text-muted">Fixed Fleet Allowance: 2,400 hrs (40 Vehicles x 60 hrs) <br> <?= esc($rangeLabel) ?> (<?= $startDate ?> to <?= $endDate ?>)</p>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover table-striped">
                <thead class="table-light">
                    <tr>
                        <th>Month</th>
                        <th>Raw Downtime (Hrs)</th>
                        <th>Fixed Allowance</th>
                        <th>Net Downtime (Hrs)</th>
                        <th>Fleet Capacity (Hrs)</th>
                        <th>Downtime %</th>
                        <th>Performance</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($monthlyDowntimeHours)): ?>
                        <?php foreach ($monthlyDowntimeHours as $report): ?>
                            <tr>
                                <td><?= $report['month'] ?></td>
                                <td><?= number_format($report['raw_hours'], 1) ?></td>
                                <td class="text-danger">- 2,400.0</td>
                                <td class="table-info"><strong><?= number_format($report['total_downtime_hours'], 1) ?></strong></td>
                                <td><?= number_format($report['total_capacity_hours']) ?></td>
                                <td><?= $report['downtime_percentage'] ?>%</td>
                                <td>
                                    <?php if ($report['downtime_percentage'] <= 5): ?>
                                        <span class="badge bg-success">Optimal</span>
                                    <?php elseif ($report['downtime_percentage'] <= 10): ?>
                                        <span class="badge bg-warning">Acceptable</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger">Critical</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="7" class="text-center">No data available</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>





<div class="row mt-3">

<div class="col-lg-4">
    
    <h4><?= lang('MaintenanceReports.detailedVehicleMaintenanceHistory') ?></h4>
</div>
<div class="col-lg-8 text-end">
<?php $adminLinkNew = site_url(ADMIN_AREA . '/reports/maintenance/'); ?>    
    <a href="<?= $adminLinkNew . 'parts-usage-by-vehicle' ?>" class="btn btn-warning btn-sm text-decoration-none mb-2">
        <i class="fas fa-tools me-2"></i> Parts usage by vehicle
    </a>
</div>

<div class="col-12 col-lg-12">

<x-admin-box>

<p><?= esc($rangeLabel) ?> (<?= $startDate ?> to <?= $endDate ?>)</p>

<div class="row mb-2">

<div class="col-md-3">
<label for="detailed_vehicle_maintenance_history_overdue_assigned_mechanic_id"><?= lang('MaintenanceReports.assignedMechanicLabel') ?></label>
<select id="detailed_vehicle_maintenance_history_overdue_assigned_mechanic_id" name="detailed_vehicle_maintenance_history_overdue_assigned_mechanic_id" class="form-select">
<option value=""><?= lang('MaintenanceReports.allMechanics') ?></option>
<option value="Unassigned">Unassigned</option>
<?php foreach ($mechanics as $mechanic): ?>
<option value="<?= esc(mb_strtoupper(mb_strtolower($mechanic['first_name'])) . ' ' . mb_strtoupper(mb_strtolower($mechanic['last_name']))) ?>">
<?= esc(mb_strtoupper(mb_strtolower($mechanic['first_name'])) . ' ' . mb_strtoupper(mb_strtolower($mechanic['last_name']))) ?>
</option>
<?php endforeach; ?>

</select>
</div>
</div>


<div class="table-responsive">
<table class="table table-sm table-hover nowrap" id="detailed_vehicle_maintenance_history_table" width="100%" style="width:100%;">
<thead>
<tr>
<th><?= lang('MaintenanceReports.tableHeaderPlateNumber') ?></th>
<th><?= lang('MaintenanceReports.tableHeaderBrand') ?></th>
<th><?= lang('MaintenanceReports.tableHeaderYear') ?></th>
<th><?= lang('MaintenanceReports.tableHeaderRequestOrderNum2') ?></th>
<th><?= lang('MaintenanceReports.tableHeaderRequestDate') ?></th>
<th><?= lang('MaintenanceReports.tableMaintenanceTypeShort') ?></th>
<th><?= lang('MaintenanceReports.tableHeaderProblemDesc') ?></th>
<th><?= lang('MaintenanceReports.tableHeaderRequestStatus') ?></th>
<th><?= lang('MaintenanceReports.tableHeaderRequestStartDate') ?></th>
<th><?= lang('MaintenanceReports.tableHeaderRequestEndDate') ?></th>
<th><?= lang('MaintenanceReports.tableHeaderAssignedMechanic') ?></th>
<th><?= lang('MaintenanceReports.tableHeaderActivityType') ?></th>
<th><?= lang('MaintenanceReports.tableHeaderActivityDate') ?></th>
<th><?= lang('MaintenanceReports.tableHeaderActivityDesc') ?></th>
<th><?= lang('MaintenanceReports.tableHeaderPartNumber') ?></th>
<th><?= lang('MaintenanceReports.tableHeaderPartName') ?></th>
<th><?= lang('MaintenanceReports.tableHeaderQuantity') ?></th>
<th><?= lang('MaintenanceReports.tableHeaderUnitCost') ?></th>
<th><?= lang('MaintenanceReports.tableHeaderTotalAmount') ?></th>

</tr>
</thead>
<tbody>

 <?php foreach ($vehicleMaintenanceHistory as $activity): ?>    

    <tr>
        <td><?= esc($activity['plate_number'] ?? 'N/A') ?></td>
        <td><?= esc($activity['vehicle_brand'] ?? 'N/A') ?></td>
        <td><?= esc($activity['vehicle_year'] ?? 'N/A') ?></td>
        <td><?= esc($activity['order_number'] ?? 'N/A') ?></td>
        <td><?= esc($activity['requested_date'] ?? 'N/A') ?></td>
        <td><?= esc(ucwords($activity['type']) ?? 'N/A') ?></td>
        <td><?= esc($activity['problem_description'] ?? 'N/A') ?></td>
        <td><?= esc(ucwords(str_replace('_', ' ', $activity['request_status'] ?? 'N/A'))) ?></td>
        <td><?= esc($activity['request_start_date'] ?? 'N/A') ?></td>
        <td><?= esc($activity['request_end_date'] ?? 'N/A') ?></td>
        <td><?= esc($activity['assigned_mechanic_name'] ?? 'Unassigned') ?></td>
        <td><?= esc(ucwords(str_replace('_', ' ', $activity['activity_type'] ?? 'N/A'))) ?></td>
        <td><?= esc($activity['activity_date'] ?? 'N/A') ?></td>
        <td><?= esc($activity['activity_description'] ?? 'N/A') ?></td>
        <td><?= esc($activity['part_number'] ?? '-') ?></td>
        <td><?= esc($activity['part_name'] ?? '-') ?></td>
        <td><?= esc($activity['quantity'] ?? '0') ?></td>
        <td>$<?= esc(number_format($activity['unit_cost'] ?? 0, 2)) ?></td>
        <td>$<?= esc(number_format($activity['total_amount'] ?? 0, 2)) ?></td>
        
    </tr>
<?php endforeach; ?>
   
</tbody>
</table>
</div>
</x-admin-box>
</div>
</div>

<?php $this->endSection() ?>

<?php $this->section('scripts') ?>

<script>

$(document).ready(function() {

// Detailed vehicle maintenance history
new DataTable('#detailed_vehicle_maintenance_history_table', {
    responsive: true,
                        layout: {
                            topStart: {
                                search: {
                                    placeholder: '<?= lang('MaintenanceReports.searchPlaceholder') ?? 'Search' ?>'
                                }
                            },
                            topEnd: [ 'pageLength', 'buttons' ],
                            bottomStart: 'info',
                            bottomEnd: 'paging'
                        },
    
     order: [
        [ 4, 'desc' ],  // Primary sort by 'Req. Date' (index 5) in descending order
        [ 12, 'desc' ]  // Secondary sort by 'Activity Date' (index 12) in descending order
    ],
    buttons: [
        {
            extend: 'excelHtml5',
            text: '<i class="fa fa-file-excel"></i> Export to Excel',
            title: 'Vehicle maintenance history',
            className: 'btn btn-success btn-sm me-1',
            exportOptions: { columns: ':visible' }
        },
        {
            extend: 'print',
            text: '<i class="fa fa-print"></i> Print',
            title: 'Vehicle maintenance history',
            className: 'btn btn-secondary btn-sm me-1',
            exportOptions: { columns: ':visible' }
        }
    ]    

});

var vehiclemaintenancehistorythtable = $('#detailed_vehicle_maintenance_history_table').DataTable();

$('#detailed_vehicle_maintenance_history_overdue_assigned_mechanic_id').on('change', function () {
        vehiclemaintenancehistorythtable.column(10).search($('#detailed_vehicle_maintenance_history_overdue_assigned_mechanic_id').val());
        vehiclemaintenancehistorythtable.draw();
    });


// Overdue maintenance requests
new DataTable('#overdue_maintenance_requests_table', {
                responsive: true,
                layout: {
                    topEnd: 'pageLength',
                    topStart: {
                        search: {
                            placeholder: '<?= lang('MaintenanceReports.searchPlaceholder') ?>'
                        }
                    },
                },
                autoWidth: false,
                order: [
                    [ 7, 'asc' ],  // Primary sort by 'Request End Date' (index 7) ascending (most overdue first)
                    [ 3, 'desc' ]  // Secondary sort by 'Severity' (index 3) descending
                ]
            });

var overduethtable = $('#overdue_maintenance_requests_table').DataTable();

$('#overdue_assigned_mechanic_id').on('change', function () {
        overduethtable.column(13).search($('#overdue_assigned_mechanic_id').val());
        overduethtable.draw();
    });

});

// 
flatpickr("#start_date", {
    enableTime: false,    // Disable time selection (date only)
    dateFormat: "Y-m-d",  // Format as YYYY-MM-DD
    minDate: "",
    maxDate: "<?= $today ?>",
    disableMobile: "true",
    "locale": {
    "firstDayOfWeek": 1 
    },
  });

flatpickr("#end_date", {
    enableTime: false,    // Disable time selection (date only)
    dateFormat: "Y-m-d",  // Format as YYYY-MM-DD
    minDate: "",
    maxDate: "<?= $today ?>",
    disableMobile: "true",
    "locale": {
    "firstDayOfWeek": 1 
    },
  });

    $(document).ready(function() {
        new DataTable('#open_maintenance_requests_table', {
            responsive: true,
            layout: {
                topEnd: 'pageLength',
                topStart: {
                    search: {
                        placeholder: '<?= lang('MaintenanceReports.searchPlaceholder') ?>' // Use lang for search placeholder
                    }
                },
            },
            autoWidth: false,
            order: [
                [ 1, 'asc' ],  // Sort by 'Requested Date' (index 1) ascending
                [ 3, 'desc' ]  // Then by 'Severity' (index 3) descending
            ]
        });

var thtable = $('#open_maintenance_requests_table').DataTable();

$('#assigned_mechanic_id').on('change', function () {
    thtable.column(12).search($('#assigned_mechanic_id').val());
    thtable.draw();
});

    });

</script>

<?php $this->endSection() ?>