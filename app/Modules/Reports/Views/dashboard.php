<?php $this->extend('master'); ?>

<?php $this->section('main'); ?>
<script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>

<script type="text/javascript">
      google.charts.load('current', {'packages':['bar']});
      google.charts.setOnLoadCallback(drawStuff);

      function drawStuff() {
        var data = new google.visualization.arrayToDataTable([
          ['Regions', 'Customers'],
          <?php foreach ($clientsByRegion as $r) {
              echo "['" .
                  esc(($r['region_name'])) .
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
        };

        var chart = new google.visualization.PieChart(document.getElementById('clients_by_sales_agent_div'));
        chart.draw(data, options);
      }


      $(window).resize(function(){
          drawChartLeadCustomersBySalesAgent();
        });


    </script>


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
<h5><i class="fas fa-chart-pie fa-fw mr-1"></i> Customer lead by Regions</h5>
<div class="d-md-flex">
<div class="p-1 flex-fill" style="overflow: hidden">              
<div id="lead_customers_by_regions_donut_chart" style="min-height: 350px; width: 100%;"></div>                        
</div>
</div>

</x-admin-box>

</div>

<div class="col-md-6">
<x-admin-box>
<h5><i class="fas fa-chart-column fa-fw mr-1"></i> Customer lead by Regions</h5>
<div class="d-md-flex">
<div class="p-1 flex-fill" style="overflow: hidden">              
<div id="lead_customers_by_regions_column_chart" style="min-height: 350px; width: 100%;"></div>                        
</div>
</div>
</x-admin-box>


<x-admin-box>
<h5><i class="fas fa-chart-pie fa-fw mr-1"></i> Customer lead by Sales agent</h5>
<div class="d-md-flex">
<div class="p-1 flex-fill" style="overflow: hidden">              
<div id="clients_by_sales_agent_div" style="min-height: 350px; width: 100%;"></div>                        
</div>
</div>

</x-admin-box>


</div>




<div class="col-md-6">

<x-admin-box>
<h5>Customer lead by Regions</h5>
<div class="table-responsive">
<table class="table table-hover">
    <thead>
        <tr>
            <th>Regions</th>
            <th>Number of Customers</th>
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
<h5>Customer lead by Sales agent</h5>
<div class="table-responsive">
<table class="table table-hover">
    <thead>
        <tr>
            <th>Sales agent</th>
            <th>Number of Customers</th>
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
