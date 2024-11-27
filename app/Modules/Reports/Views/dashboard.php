<?php $this->extend('master'); ?>

<?php $this->section('main'); ?>
<script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
<x-page-head>
<div class="row">
<div class="col">
<h2>Reports</h2>
</div>

</div>
</x-page-head>



<div class="row">


<div class="col-md-6">

<x-admin-box>
<h5><i class="fas fa-chart-pie fa-fw mr-1"></i> Customer lead by regions</h5>
<div class="d-md-flex">
<div class="p-1 flex-fill" style="overflow: hidden">              
<div id="lead_customers_by_regions_donut_chart" style="min-height: 450px; width: 100%;"></div>                        
</div>
</div>

</x-admin-box>

</div>

<div class="col-md-6">
<x-admin-box>
<h5><i class="fas fa-chart-column fa-fw mr-1"></i> Customer lead by regions</h5>
<div class="d-md-flex">
<div class="p-1 flex-fill" style="overflow: hidden">              
<div id="lead_customers_by_regions_column_chart" style="min-height: 450px; width: 100%;"></div>                        
</div>
</div>
</x-admin-box>

</div>



<div class="col-md-6">
<x-admin-box>
<h5><i class="fas fa-chart-column fa-fw mr-1"></i> Top customer lead interests by tractors</h5>
<div id="top_customer_lead_interest_by_tractors_div" style="width: 100%; height: 450px;"></div>
</x-admin-box>
</div>

<div class="col-md-6">
<x-admin-box>
<h5><i class="fas fa-chart-column fa-fw mr-1"></i> Top customer lead interests by implements</h5>
<div id="top_customer_lead_interest_by_implements_div" style="width: 100%; height: 450px;"></div>
</x-admin-box>
</div>


<div class="col-12 col-md-6">
    <x-admin-box>
<h5><i class="fas fa-chart-pie fa-fw mr-1"></i> Top customer lead interests by tractors</h5>
<div class="d-md-flex">
<div class="p-1 flex-fill" style="overflow: hidden">              
<div id="top_customer_lead_interest_by_tractors_donut_chart" style="min-height: 450px; width: 100%;"></div>                        
</div>
</div>
</x-admin-box>
</div>

<!--  -->
<div class="col-12 col-md-6">
    <x-admin-box>
<h5><i class="fas fa-chart-pie fa-fw mr-1"></i> Top customer lead interests by implements</h5>
<div class="d-md-flex">
<div class="p-1 flex-fill" style="overflow: hidden">              
<div id="top_customer_lead_interest_by_implements_donut_chart" style="min-height: 450px; width: 100%;"></div>                        
</div>
</div>
</x-admin-box>
</div>



<div class="col-12 col-md-6">
<x-admin-box>
<h5><i class="fas fa-chart-pie fa-fw mr-1"></i> Customer lead by sales agent</h5>
<div id="clients_by_sales_agent_div" style="width: 100%; min-height: 450px; "></div>                        
</x-admin-box>
</div>

<div class="col-12 col-md-6">
<x-admin-box>
<?php
//print_r($statusFollowUpVsSalesAgentStackedColumnChart);
?>

<h5><i class="fas fa-chart-column fa-fw mr-1"></i> Customer status follow-up by sales agent <small class="text-secondary">(Past 3 months)</small></h5>    
<div id="customer_status_follow_up_by_sales_agent_stacked_column_chart" style="width: 100%; height: 450px;"></div>
</x-admin-box>
</div> 



<div class="col-md-6">

<x-admin-box>
<h5><i class="fas fa-table fa-fw mr-1"></i> Customer lead by regions</h5>
<div class="table-responsive">
<table class="table table-hover">
    <thead class="table-light">
        <tr>
            <th>Regions</th>
            <th>Number of customers</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($clientsByRegion as $row): ?>
            <tr>
                <td><?= esc(standardize_name($row['region_name'])) ?></td>
                <td><?= esc($row['client_count']) ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
</div>
</x-admin-box>

</div>


<div class="col-md-6">

<x-admin-box>
<h5><i class="fas fa-table fa-fw mr-1"></i> Customer lead by sales agent</h5>
<div class="table-responsive">
<table class="table table-hover">
    <thead class="table-light">
        <tr>
            <th>Sales agent</th>
            <th>Number of customers</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($clientsBySalesAgent as $agent): ?>
            <tr>
                <td><?= esc(standardize_name($agent['agent_full_name'])) ?></td>
                <td><?= esc($agent['client_count']) ?></td>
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
      google.charts.load('current', {'packages':['bar']});
      google.charts.setOnLoadCallback(drawStuff);

      function drawStuff() {
        var data = new google.visualization.arrayToDataTable([
          ['Regions', 'CUSTOMERS'],
          <?php foreach ($clientsByRegion as $r) {
              echo "['" .
                  esc($r['region_name']) .
                  "', " .
                  esc($r['client_count']) .
                  '],';
          } ?>
      
        ]);

        var options = {
          title: 'Customer lead by regions',
          width: 'auto',
          legend: { position: 'none' },
         
          bars: 'horizontal', // Required for Material Bar Charts.
          axes: {
            x: {
              0: { side: 'top', label: 'Customer lead'} // Top x-axis.
            }
          },
          bar: { groupWidth: "90%" }
        };

        var chart = new google.charts.Bar(document.getElementById('lead_customers_by_regions_column_chart'));
        chart.draw(data, options);
      };

      $(window).resize(function(){
          drawStuff();
        });

// Customer lead by Regions Pie chart
google.charts.load("current", {packages:["corechart"]});
      google.charts.setOnLoadCallback(drawChartLeadCustomersByRegions);
      function drawChartLeadCustomersByRegions() {
        var data = google.visualization.arrayToDataTable([
          ['Regions', 'Customer lead'],
          <?php foreach ($clientsByRegion as $r) {
              echo "['" .
                  esc($r['region_name']) .
                  "', " .
                  esc($r['client_count']) .
                  '],';
          } ?> 
        ]);

        var options = {
          title: '',
          pieHole: 0.4,
          chartArea: {width: '80%', height: '70%'},
        };

        var chart = new google.visualization.PieChart(document.getElementById('lead_customers_by_regions_donut_chart'));
        chart.draw(data, options);
      }

            $(window).resize(function(){
          drawChartLeadCustomersByRegions();
        });



      // Customer lead by Sales agent Pie chart
google.charts.load("current", {packages:["corechart"]});
      google.charts.setOnLoadCallback(drawChartLeadCustomersBySalesAgent);

      function drawChartLeadCustomersBySalesAgent() {
        var data = google.visualization.arrayToDataTable([
          ['Regions', 'Customer lead'],
          <?php foreach ($clientsBySalesAgent as $agent) {
              echo "['" .
                  esc(standardize_name($agent['agent_full_name'])) .
                  "', " .
                  esc($agent['client_count']) .
                  '],';
          } ?> 
        ]);

        var options = {
          title: '',
          pieHole: 0.4,
          chartArea: {width: '80%', height: '70%'},
        };

        var chart = new google.visualization.PieChart(document.getElementById('clients_by_sales_agent_div'));
        chart.draw(data, options);
      }


      $(window).resize(function(){
          drawChartLeadCustomersBySalesAgent();
        });


    


        // Top customer lead interests by tractors (start here)

        google.charts.load('current', {'packages':['bar']});
        google.charts.setOnLoadCallback(drawTendersByIndustry);
        function drawTendersByIndustry() {
        var industryData = new google.visualization.arrayToDataTable([
        ['TRACTORS', 'CUSTOMER INTERESTS'],       
        
        <?php foreach ($topItemsInterestByTractors as $interestCount) {
              echo "['" .
                  esc(standardize_name($interestCount['item_name'])) .
                  "', " .
                  esc($interestCount['count_interest']) .
                  '],';
          } ?> 
        ]);
        var options = {
        width: "auto",

         vAxis: {
              gridlines: {
                count: 0
              }
            },

        legend: { position: 'none' },
       
        axes: {
        x: {
        0: { side: 'top', label: 'Tractors'} 
        }
        },
        bar: { groupWidth: "90%" }
        };


        var chart = new google.charts.Bar(document.getElementById('top_customer_lead_interest_by_tractors_div'));
        chart.draw(industryData, google.charts.Bar.convertOptions(options));
        $(window).resize(function(){
        var view = new google.visualization.DataView(industryData);
        chart.draw(view, options);
        });
        };




        // Top customer lead interests by tractors (donut chart)
      google.charts.load("current", {packages:["corechart"]});
      google.charts.setOnLoadCallback(drawDonuChartCustomerLeadInterestByTractors);
      function drawDonuChartCustomerLeadInterestByTractors() {
        var dataCustomerLeadInterestByTractors = google.visualization.arrayToDataTable([
          ['Task', 'Hours per Day'],
          <?php foreach ($topItemsInterestByTractors as $interestCount) {
              echo "['" .
                  esc(standardize_name($interestCount['item_name'])) .
                  "', " .
                  esc($interestCount['count_interest']) .
                  '],';
          } ?> 
        ]);

        var options = {
          
          pieHole: 0.4,
          chartArea: {width: '80%', height: '70%'},
        };

        var chart = new google.visualization.PieChart(document.getElementById('top_customer_lead_interest_by_tractors_donut_chart'));
        chart.draw(dataCustomerLeadInterestByTractors, options);
      }
      // Top customer lead interests by tractors (ends here)


      // Top customer lead interests by implements (start here)

        google.charts.load('current', {'packages':['bar']});
        google.charts.setOnLoadCallback(drawCustomerInterestsByImplements);
        function drawCustomerInterestsByImplements() {
        var interestImplementsData = new google.visualization.arrayToDataTable([
        ['IMPLEMENTS', 'CUSTOMER INTERESTS'],       
        
        <?php foreach ($topItemsInterestByImplements as $interestImplementsCount) {
              echo "['" .
                  esc(standardize_name($interestImplementsCount['item_name'])) .
                  "', " .
                  esc($interestImplementsCount['count_interest']) .
                  '],';
          } ?> 
        ]);
        var options = {
        width: "auto",

         vAxis: {
              gridlines: {
                count: 0
              }
            },

        legend: { position: 'none' },
        
        axes: {
        x: {
        0: { side: 'top', label: 'Implements'} 
        }
        },
        bar: { groupWidth: "90%" }
        };


        var chart = new google.charts.Bar(document.getElementById('top_customer_lead_interest_by_implements_div'));
        chart.draw(interestImplementsData, google.charts.Bar.convertOptions(options));
        $(window).resize(function(){
        var view = new google.visualization.DataView(interestImplementsData);
        chart.draw(view, options);
        });
        };




        // Top customer lead interests by implements (donut chart)
      google.charts.load("current", {packages:["corechart"]});
      google.charts.setOnLoadCallback(drawCustomerInterestsByImplementsChart);
      function drawCustomerInterestsByImplementsChart() {
        var topItemsInterestByImplementsData = google.visualization.arrayToDataTable([
          ['Items', 'Customer interests'],
          <?php foreach ($topItemsInterestByImplements as $interestImplementsCount) {
              echo "['" .
                  esc(standardize_name($interestImplementsCount['item_name'])) .
                  "', " .
                  esc($interestImplementsCount['count_interest']) .
                  '],';
          } ?> 
        ]);

        var options = {
          
          pieHole: 0.4,
          chartArea: {width: '80%', height: '70%'},
        };

        var chart = new google.visualization.PieChart(document.getElementById('top_customer_lead_interest_by_implements_donut_chart'));
        chart.draw(topItemsInterestByImplementsData, options);
      }
      // Top customer lead interests by tractors (ends here)


    google.setOnLoadCallback(drawStackedChartCustomerStatusFollowupBySalesAgent);
    function drawStackedChartCustomerStatusFollowupBySalesAgent() {
      var dataCustomerStatusFollowupStackedColumnChart = google.visualization.arrayToDataTable([
        ["Month", "Brhane Gonfa", "Dagim  Melese", "Feven Mulualem", "Netsanet Manasbot", "Others"],

        <?php

        foreach ($statusFollowUpVsSalesAgentStackedColumnChart as $sf){

        $statusYear = $sf['status_year'];
        $statusMonth = $sf['status_month'];              
        $brhaneGonfa = $sf['brhanegonfa'];
        $dagimMelese = $sf['dagimmelese'];
        $fevenMulualem = $sf['fevenmulualem'];  
        $netsanetManasbot = $sf['netsanetmanasbot'];             
        $others = $sf['others'];
        echo  "['$statusMonth $statusYear '" . ", ".$brhaneGonfa . ", ".$dagimMelese.", ".$fevenMulualem.", ".$netsanetManasbot.", ".$others."  ],"; 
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

<?php $this->endSection() ?>