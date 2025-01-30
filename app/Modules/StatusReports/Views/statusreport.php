<?php $this->extend('master'); ?>

<?php $this->section('main'); ?>
<script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
<x-page-head>
<div class="row">
<div class="col">
<h2>Status reports</h2>
</div>

</div>
</x-page-head>



<div class="row mb-3">
<div class="col-12 col-lg-6 col-xl mb-3">
<div class="card" >
<div class="card-body">
<h6 class="card-title">Followed up customers<br/>
<span class="card-subtitle font-weight-light text-muted text-xs">Past 7 days</span>  
<br/>
<span class="h2">
<?= $totalFollowedUpCustomersPast7Days ?>
</span>
</h6>
</div>
</div>
</div>
<div class="col-12 col-lg-6 col-xl mb-3">
<div class="card" >
<div class="card-body">
<h6 class="card-title">Status follow-up<br/>
<span class="card-subtitle font-weight-light text-muted text-xs">Past 7 days</span> 
<br/>
<span class="h2">
<?= $totalFollowUpsPast7Days ?>
</span>
</h6>
</div>
</div>
</div>
<div class="col-12 col-lg-6 col-xl mb-3">
<div class="card" >
<div class="card-body">
<h6 class="card-title">Realtime  <br/>
<span class="card-subtitle font-weight-light text-xs">Past 1 hour</span> 
<br/>
<span class="h2">
<?= $totalFollowUpsPast1Hour ?>
</span>
</h6>
</div>
</div>
</div>
</div>




<div class="row mb-5">
<div class="col-lg-8 pr-lg-2">

<div class="card h-100">
<div class="card-body"> 
<h5><i class="fas fa-chart-line fa-fw mr-1"></i> Status follow-up <small class="text-secondary">(Past 3 months)</small></h5>
<div class="d-md-flex">
<div class="p-1 flex-fill" style="overflow: hidden">              
<div id="statu_followup_linechart_material" style="min-height: 470px; width: 100%;"></div>
 
                
</div>
</div>

</div>
</div>

</div>
<div class="col-lg-4 pl-lg-2">

<div class="card h-100">
<div class="card-body"> 

<h6>STATUS FOLLOW-UP IN PAST 24 HOURS</h6>
<div class="real-time-user display-4 font-weight-normal">
<b><?= $totalFollowUpsPast24Hours ?></b>
  
<div id="status_follow_up_past_24_hours" style="width: 99%; height: auto; min-height: 160px;"></div>
<div class="list-group-flush mt-3">
<div class="list-group-item d-flex justify-content-between px-0 py-1 border-top-0">
<p class="mb-0"><span style="font-size: 15px;">SALES AGENT</span></p>
<p class="mb-0"><span style="font-size: 15px;">STATUS</span></p>
</div>
<?php foreach ($followUpsGroupedBySalesAgentPast24Hours as $row): ?>
                
<div class="list-group-item d-flex justify-content-between px-0 py-1">
<span style="font-size: 15px;"><?= $row['sales_agent'] ?></span>
<span style="font-size: 15px;"><?= $row['total_follow_ups'] ?>
</div>
<?php endforeach; ?>

</div>
</div>
</div>


</div>
</div>
</div>


<div class="row">


<div class="col-md-6">

<x-admin-box>
<h5><i class="fas fa-chart-pie fa-fw mr-1"></i> Customer follow-up overview <small class="text-secondary">(Past 30 days)</small></h5>
            
<div id="customer_lead_follow_up_breaddown_by_status" style="min-height: 450px; width: 100%;"></div>                        

</x-admin-box>

</div>

<div class="col-md-6">
<x-admin-box>
<h5><i class="fas fa-table fa-fw mr-1"></i> Follow-up aging report <small class="text-secondary">(Past 30 days)</small></h5>
<div class="d-md-flex table-responsive">
<div class="p-1 flex-fill" style="overflow: hidden">              

<table class="table table-hover">
            <thead class="table-light">
                <tr>
                    <th>Overdue interval</th>
                    <th>Total follow-ups</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($overdueData as $row): ?>
                    <tr>
                        <td><?= $row['overdue_interval'] ?></td>
                        <td><?= $row['total_follow_ups'] ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
                        
</div>
</div>
</x-admin-box>


</div>


<div class="col-12 col-md-7">
<x-admin-box>
<h5><i class="fas fa-chart-column fa-fw mr-1"></i> Follow-up metrics comparison <small class="text-secondary">(Current vs Previous month)</small></h5>    
<div id="monthly_follow_up_summary_chart_div" style="width: 100%; min-height: 450px; "></div>
</x-admin-box>
</div> 



<div class="col-12 col-md-5">
<x-admin-box>
<h5><i class="fas fa-table fa-fw mr-1"></i> Current month weekly summary</h5>


<!-- Weekly Summary Table -->
        <div class="table-responsive">
        <table class="table table-hover">
            <thead class="table-light">
                <tr>
                    <th>Week</th>
                    <th>In-progress</th>
                    <th>Completed</th>
                    <th>Overdue</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($currentMonthData as $row): ?>
                    <tr>
                        <td>Week <?= $row['week_number'] ?></td>
                        <td><?= $row['in_progress_count'] ?></td>
                        <td><?= $row['completed_count'] ?></td>
                        <td><?= $row['failed_count'] ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        </div>
        



</x-admin-box>
</div>




<div class="col-12 col-md-7">
    <x-admin-box>
<h5><i class="fas fa-table fa-fw mr-1"></i> Customer engagement report <small class="text-secondary">(Past 30 days)</small></h5>
<p>Date range: <?= $startDateDefault ?> to <?= $today ?></p>
<div class="table-responsive">
<table data-order='[[ 1, "desc" ]]' id="customerEngagementTable" class="table table-sm table-hover" width="100%" style="width:100%;">
            <thead class="table-light">
                <tr>
                    <th>Customer</th>
                    <th>Total follow-ups</th>
                    <th>Completed</th>
                    <th>Inprogress</th>
                    <th>Engagement rate (%)</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($customerEngagement as $ceng): ?>
                    <tr>
                        <td><?= standardize_name(esc($ceng['customer_name'])) ?></td>
                        <td><?= $ceng['total_followups'] ?></td>
                        <td><?= $ceng['completed_followups'] ?></td>
                        <td><?= $ceng['in_progress_followups'] ?></td>
                        <td><?= $ceng['engagement_rate'] ?>%</td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
</div>
</x-admin-box>
</div>



<div class="col-12 col-md-5">
<x-admin-box>
<h5><i class="fas fa-chart-column fa-fw mr-1"></i> Customer status follow-up by sales agent</h5>
<p>Past 3 months</p>
<div id="customer_status_follow_up_by_sales_agent_stacked_column_chart" style="width: 100%; height: 450px;"></div>
</x-admin-box>
</div> 







<div class="col-12 col-md-6 d-none">
    <x-admin-box>
<h5><i class="fas fa-chart-pie fa-fw mr-1"></i> Customer priority report</h5>
<div class="d-md-flex">
<div class="p-1 flex-fill" style="overflow: hidden">              
<div id="top_customer_lead_interest_by_tractors_donut_chart" style="min-height: 450px; width: 100%;"></div>                        
</div>
</div>
</x-admin-box>
</div>

<div class="col-12 col-md-6 d-none">
  <x-admin-box>
<h5><i class="fas fa-chart-column fa-fw mr-1"></i> Follow-up effectiveness report</h5>
<div id="top_customer_lead_interest_by_implements_div" style="width: 100%; height: 450px;"></div>
</x-admin-box>
</div>





<div class="col-md-6 d-none">
<x-admin-box>
<h5><i class="fas fa-chart-column fa-fw mr-1"></i> Lost Opportunities Report</h5>
<div id="top_customer_lead_interest_by_tractors_div" style="width: 100%; height: 450px;"></div>
</x-admin-box>
</div>

<div class="col-md-6 d-none">

</div>

<div class="col-md-7">

<x-admin-box>
<h5><i class="fas fa-table fa-fw mr-1"></i> Team performance report <small class="text-secondary">(Past 30 days)</small></h5>
<p>Date range: <?= $startDateDefault ?> to <?= $today ?></p>
<div class="table-responsive">
<table class="table table-hover">
    <thead class="table-light">
         <tr>
                    <th>Team member</th>
                    <th>Total follow-ups</th>
                    <th>Completed</th>
                    <th>In-progress</th>
                    <th>Failed</th>
                    <th>Completion rate (%)</th>
                </tr>
    </thead>
    <tbody>

      <?php foreach ($teamPerformanceData as $row): ?>
                    <tr>
                        <td><?= $row['team_member'] ?></td>
                        <td><?= $row['total_followups'] ?></td>
                        <td><?= $row['completed_followups'] ?></td>
                        <td><?= $row['inprogress_followups'] ?></td>
                        <td><?= $row['failed_followups'] ?></td>
                        <td><?= $row['completion_rate'] ?>%</td>
                    </tr>
                <?php endforeach; ?>
         
    </tbody>
</table>
</div>
</x-admin-box>

</div>



<div class="col-md-5">

<x-admin-box>
<h5><i class="fas fa-table fa-fw mr-1"></i> Follow-ups by sales agents <small class="text-secondary">(Past 7 days)</small></h5>
<p>Date range: <?= $startDatePast7Days ?> to <?= $today ?></p>
<div class="table-responsive">
<table class="table table-hover">
    <thead class="table-light">
        <tr>
            <th>Sales agent</th>
            <th>Total follow-ups</th>
        </tr>
    </thead>
    <tbody>

        <?php foreach ($teamPerformanceDataPast7Days as $tp): ?>
                    <tr>
                        <td><?= $tp['team_member'] ?></td>
                        <td><?= $tp['total_followups'] ?></td>
                        
                        
                        
                        
                    </tr>
                <?php endforeach; ?>
       
    </tbody>
</table>
</div>
</x-admin-box>

</div>




</div>    

<?php $this->endSection(); ?>


<?php $this->section('scripts') ?>


<script>

  

    // status follow start


  google.charts.load('current', {'packages':['line']});
  google.charts.setOnLoadCallback(drawatActiveUsersActivitiesLineChart);
  function drawatActiveUsersActivitiesLineChart()
  {
  var data = new google.visualization.DataTable(<?= $statusFollowUpsForLastThreeMonthsGoogleChart ?>);
  var options = {  
  vAxis : {
  gridlines : {
  count : 0
  }
  }, 
  width: 'auto',
  height: 470,
  hAxis: {
  format: 'MMM d'          
  },
  legend: {position: 'none'},
    chart: {
  title: ' '
 },             
  };
  var chart = new google.charts.Line(document.getElementById('statu_followup_linechart_material'));
  chart.draw(data, google.charts.Line.convertOptions(options));
  $(window).resize(function(){
  var view = new google.visualization.DataView(data);
  chart.draw(view, options);
  });
  }

    // Status follow end



google.charts.load('current', {'packages':['bar']});
google.charts.setOnLoadCallback(drawStuff);
function drawStuff() {
var data = new google.visualization.arrayToDataTable([
['Hour', 'Follow-Ups'],
<?php /*getTenderVisitorsByHours(); */ ?>
<?php foreach ($followUpDataPast24Hours as $row): ?>
['<?= $row['followup_hour'] ?>:00', <?= $row['total_follow_ups'] ?>],
<?php endforeach; ?>
]);
var options = {
width: 'auto',
legend: { position: 'none' },
/*  chart: {
title: 'Chess opening moves',
subtitle: 'popularity by percentage' }, */
gridlines: {
color: 'none'
},
axes: {
x: {
0: { side: 'top', label: ' '} // Top x-axis.
}
},
vAxis: {
gridlines: { color: 'transparent' },
minValue: 0,
//  title: "Quantity",
//format: '#',
maxValue: 28
},
bar: { groupWidth: "90%" }
};
var chart = new google.charts.Bar(document.getElementById('status_follow_up_past_24_hours'));
// Convert the Classic options to Material options.
chart.draw(data, google.charts.Bar.convertOptions(options));
};


// customer_lead_follow_up_breaddown_by_status
google.charts.load("current", {packages:["corechart"]});
      google.charts.setOnLoadCallback(drawChartLeadCustomersByRegions);
      function drawChartLeadCustomersByRegions() {
        var data = google.visualization.arrayToDataTable([
          ['Status', 'Follow-ups'],
          <?php foreach ($followUpsBreakdownByStatus as $sfByStatus) {
              echo "['" .
                  esc($sfByStatus['status']) .
                  "', " .
                  esc($sfByStatus['total_follow_ups']) .
                  '],';
          } ?> 
        ]);

        var options = {
          
          pieHole: 0.4,
          chartArea: {width: '80%', height: '70%'},
        };

        var chart = new google.visualization.PieChart(document.getElementById('customer_lead_follow_up_breaddown_by_status'));
        chart.draw(data, options);
      }

            $(window).resize(function(){
          drawChartLeadCustomersByRegions();
        });


    // Customer status follow-up by sales agent
    google.setOnLoadCallback(drawStackedChartCustomerStatusFollowupBySalesAgent);
    function drawStackedChartCustomerStatusFollowupBySalesAgent() {
      var dataCustomerStatusFollowupStackedColumnChart = google.visualization.arrayToDataTable([
        ["Month", "Yenesaw Teshome", "Dagim  Melese", "Feven Mulualem", "Netsanet Manasbot", "Meron Tesfay", "Others"],

        <?php 
    foreach ($statusFollowUpVsSalesAgentStackedColumnChart as $sf) {
     $statusYear = $sf['status_year'];
     $statusMonth = $sf['status_month'];
     $brhaneGonfa = $sf['brhanegonfa'];
     $dagimMelese = $sf['dagimmelese'];
     $fevenMulualem = $sf['fevenmulualem'];
     $netsanetManasbot = $sf['netsanetmanasbot'];
     $meronTesfay = $sf['merontesfay'];
     //$biniamGetachew = $sf['biniamgetachew'];
     $others = $sf['others'];

     echo "['$statusMonth $statusYear '" .
         ', ' .
         $brhaneGonfa .
         ', ' .
         $dagimMelese .
         ', ' .
         $fevenMulualem .
         ', ' .
         $netsanetManasbot .
         ', ' .
         $meronTesfay .
         ', ' .
         $others .
         '  ],';
             }

            ?>

        
      ]);
      var optionStackedColumn = {
        
        bars: "vertical",
        isStacked: true,
        series: {
          0: { targetAxisIndex: 1 },
          1: { targetAxisIndex: 1 },
          2: { targetAxisIndex: 1 },
          3: { targetAxisIndex: 1 },
          4: { targetAxisIndex: 1 },
        },
        vAxes: {
          0: { format: "decimal", viewWindow: { min: 0 } },
          1: { format: "decimal", viewWindow: { min: 0 } },
          2: { format: "decimal", viewWindow: { min: 0 } },
          3: { format: "decimal", viewWindow: { min: 0 } },
        },
        height: 450,
        legend: { position: "none" },
         bar: { groupWidth: '100%' },
      };
      var chart = new google.charts.Bar(
        document.getElementById("customer_status_follow_up_by_sales_agent_stacked_column_chart"),
      );
      chart.draw(
        dataCustomerStatusFollowupStackedColumnChart,
        google.charts.Bar.convertOptions(optionStackedColumn),
      );
    }



    </script>


<script type="text/javascript">
            google.charts.load('current', {'packages':['corechart']});
            google.charts.setOnLoadCallback(drawMetricsComparisonChart);

            function drawMetricsComparisonChart() {
                var data = google.visualization.arrayToDataTable([
                    ['Week', 'CM (In-progress)', 'PM (In-progress)', 
                             'CM (Completed)', 'PM (Completed)',
                             'CM (Faild)', 'PM (Faild)'],
                    <?php foreach ($currentMonthData as $index => $currentRow): 
                        $prevRow = $previousMonthData[$index] ?? ['week_number' => $currentRow['week_number'], 'in_progress_count' => 0, 'completed_count' => 0, 'failed_count' => 0]; ?>
                        ['Week <?= $currentRow['week_number'] ?>', 
                         <?= $currentRow['in_progress_count'] ?>, <?= $prevRow['in_progress_count'] ?>, 
                         <?= $currentRow['completed_count'] ?>, <?= $prevRow['completed_count'] ?>, 
                         <?= $currentRow['failed_count'] ?>, <?= $prevRow['failed_count'] ?>],
                    <?php endforeach; ?>
                ]);

                var options = {
                    title: '',
                    vAxis: {title: 'Count'},
                    hAxis: {title: 'Week'},
                    seriesType: 'bars',
                    series: {5: {type: 'line'}}
                };

                /*var chart = new google.visualization.ComboChart(document.getElementById('monthly_follow_up_summary_chart_div'));
                chart.draw(data, options);*/

                var chart = new google.charts.Bar(document.getElementById('monthly_follow_up_summary_chart_div'));

               chart.draw(data, google.charts.Bar.convertOptions(options));

            }
        </script>

        <script>
          $(document).ready( function () {
            $('#customerEngagementTable').DataTable({

              layout: {
            topEnd: 'pageLength',
        topStart: {
            search: {
                placeholder: 'Search'
            }
        },

    }
            });
          } );
        </script>

<?php $this->endSection() ?>