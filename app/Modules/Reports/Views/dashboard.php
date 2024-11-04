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
                  esc($r['region_name']) .
                  "', " .
                  esc($r['client_count']) .
                  '],';
          } ?>
      
        ]);

        var options = {
          title: 'Lead customers by regions',
          width: 'auto',
          legend: { position: 'none' },
         
          bars: 'horizontal', // Required for Material Bar Charts.
          axes: {
            x: {
              0: { side: 'top', label: 'Customers'} // Top x-axis.
            }
          },
          bar: { groupWidth: "90%" }
        };

        var chart = new google.charts.Bar(document.getElementById('lead_customers_by_regions_div'));
        chart.draw(data, options);
      };


google.charts.load("current", {packages:["corechart"]});
      google.charts.setOnLoadCallback(drawChart);
      function drawChart() {
        var data = google.visualization.arrayToDataTable([
          ['Regions', 'Customers'],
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

        var chart = new google.visualization.PieChart(document.getElementById('donutchart'));
        chart.draw(data, options);
      }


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
<h5><i class="fas fa-chart-pie fa-fw mr-1"></i> Lead customers by Region</h5>
<div class="d-md-flex">
<div class="p-1 flex-fill" style="overflow: hidden">              
<div id="donutchart" style="min-height: 350px; width: 100%;"></div>                        
</div>
</div>

</x-admin-box>

</div>

<div class="col-md-6">
<x-admin-box>
<h5><i class="fas fa-chart-column fa-fw mr-1"></i> Lead customers by Region</h5>
<div class="d-md-flex">
<div class="p-1 flex-fill" style="overflow: hidden">              
<div id="lead_customers_by_regions_div" style="min-height: 350px; width: 100%;"></div>                        
</div>
</div>
</x-admin-box>
</div>




<div class="col-md-10">

    <x-admin-box>
<h5>Lead customers by Region</h5>
<div class="table-responsive">
<table class="table table-hover">
    <thead>
        <tr>
            <th>Region</th>
            <th>Number of Customers</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($clientsByRegion as $row): ?>
            <tr>
                <td><?= esc($row['region_name']) ?></td>
                <td><?= esc($row['client_count']) ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
</div>
</x-admin-box>

</div>

</div>    

<?php $this->endSection(); ?>
