<?php $this->extend('master'); ?>

<?php $this->section('main'); ?>

<?php $this->section('scripts') ?>
<script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
<?php $this->endSection() ?>

<x-page-head>
<div class="row">
<div class="col">
<h2><?= lang('Reports.reportTitle') ?></h2>
</div>

</div>
</x-page-head>



 <!-- Tabs -->
<ul class="nav nav-tabs nav-fill" id="reportTabs" role="tablist" style="margin-bottom: -2px;">
    <li class="nav-item" role="presentation">
        <button class="nav-link active" id="proforma-tab" data-bs-toggle="tab" data-bs-target="#proforma" type="button" role="tab" aria-controls="proforma" aria-selected="true"
                hx-get="<?= $adminLink . 'proformasnapshot' ?>" hx-trigger="load" hx-target="#proforma" hx-swap="innerHTML">
            <?= lang('FinancialDocuments.quoteName') ?>
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="sales-tab" data-bs-toggle="tab" data-bs-target="#sales" type="button" role="tab" aria-controls="sales" aria-selected="false"
                hx-get="<?= $adminLink . 'salessnapshot' ?>" hx-trigger="click once" hx-target="#sales" hx-swap="innerHTML">
            <?= lang('FinancialDocuments.salesInvoiceTitle') ?>
        </button>
    </li>
   
</ul>


<div class="bg-white p-2 p-sm-4 mb-5 border rounded-3 shadow-sm">
    <!-- Tab Content -->
    <div class="tab-content mt-4" id="reportTabsContent">
        <div class="tab-pane fade show active" id="proforma" role="tabpanel" aria-labelledby="proforma-tab">
            <div class="tab-pane-loading"><?= lang('Reports.loading') ?></div>
        </div>
        <div class="tab-pane fade" id="sales" role="tabpanel" aria-labelledby="sales-tab">
            <div class="tab-pane-loading"><?= lang('Reports.loading') ?></div>
        </div>
     
    </div>
</div>

<div class="row">


<div class="col-md-6">

<x-admin-box>
<h5><i class="fas fa-chart-pie fa-fw mr-1"></i> <?= lang('Reports.customer_lead_by_regions') ?></h5>
<div class="d-md-flex">
<div class="p-1 flex-fill" style="overflow: hidden">              
<div id="lead_customers_by_regions_donut_chart" style="min-height: 450px; width: 100%;"></div>                        
</div>
</div>

</x-admin-box>

</div>

<div class="col-md-6">
<x-admin-box>
<h5><i class="fas fa-chart-column fa-fw mr-1"></i> <?= lang('Reports.customer_lead_by_regions') ?></h5>
<div class="d-md-flex">
<div class="p-1 flex-fill" style="overflow: hidden">              
<div id="lead_customers_by_regions_column_chart" style="min-height: 450px; width: 100%;"></div>                        
</div>
</div>
</x-admin-box>

</div>



<div class="col-md-6">
<x-admin-box>
<h5><i class="fas fa-chart-column fa-fw mr-1"></i> <?= lang('Reports.top_customer_lead_interests_by_tractors') ?></h5>
<div id="top_customer_lead_interest_by_tractors_div" style="width: 100%; height: 450px;"></div>
</x-admin-box>
</div>

<div class="col-md-6">
<x-admin-box>
<h5><i class="fas fa-chart-column fa-fw mr-1"></i> <?= lang('Reports.top_customer_lead_interests_by_implements') ?></h5>
<div id="top_customer_lead_interest_by_implements_div" style="width: 100%; height: 450px;"></div>
</x-admin-box>
</div>


<div class="col-12 col-md-6">
    <x-admin-box>
<h5><i class="fas fa-chart-pie fa-fw mr-1"></i> <?= lang('Reports.top_customer_lead_interests_by_tractors') ?></h5>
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
<h5><i class="fas fa-chart-pie fa-fw mr-1"></i> <?= lang('Reports.top_customer_lead_interests_by_implements') ?></h5>
<div class="d-md-flex">
<div class="p-1 flex-fill" style="overflow: hidden">              
<div id="top_customer_lead_interest_by_implements_donut_chart" style="min-height: 450px; width: 100%;"></div>                        
</div>
</div>
</x-admin-box>
</div>

<div class="col-12 col-md-6">
<x-admin-box>
<h5><i class="fas fa-chart-pie fa-fw mr-1"></i> <?= lang('Reports.customer_lead_by_sales_agent') ?></h5>
<div id="clients_by_sales_agent_div" style="width: 100%; min-height: 450px; "></div>                        
</x-admin-box>
</div>

<div class="col-12 col-md-6">
<x-admin-box>

<h5><i class="fas fa-chart-column fa-fw mr-1"></i> <?= lang('Reports.customer_status_follow_up_by_sales_agent') ?> <small class="text-secondary">(<?= lang('Reports.labelPast3Months') ?>)</small></h5>    
<div id="customer_status_follow_up_by_sales_agent_stacked_column_chart" style="width: 100%; height: 450px;"></div>
</x-admin-box>
</div> 



<div class="col-md-6">

<x-admin-box>
<h5><i class="fas fa-table fa-fw mr-1"></i> <?= lang('Reports.customer_lead_by_regions') ?></h5>
<div class="table-responsive">
<table class="table table-hover">
    <thead class="table-light">
        <tr>
            <th><?= lang('Regions.regionTitle') ?></th>
            <th><?= lang('Reports.number_of_customers') ?></th>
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
<h5><i class="fas fa-table fa-fw mr-1"></i> <?= lang('Reports.customer_lead_by_sales_agent') ?></h5>
<div class="table-responsive">
<table class="table table-hover">
    <thead class="table-light">
        <tr>
            <th><?= lang('Reports.sales_agent') ?></th>
            <th><?= lang('Reports.number_of_customers') ?></th>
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

<div class="col-md-12">
  <x-admin-box>
    <h5><i class="fas fa-table fa-fw mr-1"></i> <?= lang('Reports.customer_lead_item_interests') ?></h5>


    <div class="table-responsive">
<table data-order='[[ 0, "asc" ]]' id="customerInterestsDatatable" class="table table-sm table-hover" width="100%" style="width:100%;"></table>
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
                  esc(mb_strtoupper($r['region_name'])) .
                  "', " .
                  esc($r['client_count']) .
                  '],';
          } ?>
      
        ]);

        var options = {
          title: '<?= lang('Reports.customer_lead_by_regions') ?>',
          width: 'auto',
          legend: { position: 'none' },
          series: {
                    0: { color: '#3366CC' } // Google Blue (#3366CC)
                },          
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
                  esc(mb_strtoupper($r['region_name'])) .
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
        series: {
                    0: { color: '#3366CC' } // Google Blue (#3366CC)
                }, 
       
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
        series: {
                    0: { color: '#3366CC' } // Google Blue (#3366CC)
                }, 
        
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

    // Customer status follow-up by sales agent
    google.setOnLoadCallback(drawStackedChartCustomerStatusFollowupBySalesAgent);
    function drawStackedChartCustomerStatusFollowupBySalesAgent() {
      var dataCustomerStatusFollowupStackedColumnChart = google.visualization.arrayToDataTable([
        ["Month", "Yenesaw Teshome", "Dagim  Melese", "Feven Mulualem", "Netsanet Manasbot", "Others"],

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



var dataSetCustomerInterests = [
<?php if (isset($customerInterests) && count($customerInterests)) : ?>
<?php foreach ($customerInterests as $ci) : ?>

<?php

if (auth()->user()->can('clients.view')) {
    $displayEdit = '';
} else {
    $displayEdit = 'display:none;';
}

$client_hash_id = $ci['client_hash_id'];

$buttons =
    "<div class='dropdown'><button class='btn btn-default btn-sm dropdown-toggle btn-3-dots' type='button' data-bs-toggle='dropdown' aria-expanded='false'></button><ul class='dropdown-menu'><li style='$displayEdit'><a class='dropdown-item' href='" .
    url_to('customer-show', $client_hash_id) .
    "'>" .
    lang('Clients.show') .
    '</a></li></ul></div>';

$title = esc(standardize_name($ci['client_name']));
$titleLink = $title;
$titleLink =
    "<a href='" . url_to('customer-show', $ci['client_hash_id']) . "'>" . $title . '</a>';
?>

<?php 


$customerName = preg_replace('/[^A-Za-z0-9_~`\/@!$.%^#&*\\()+-=]/',' ', $ci['client_name']);

echo ' [ "' .
    esc(mb_strtoupper(trim($customerName))) .
    '", 
"' .
    esc(mb_strtoupper(trim($ci['phone']))) .
    '",
"' .
    esc(mb_strtoupper(mb_strtolower($ci['item_title']))) .
    '",
"' .
    esc($ci['quantity']) .
    '",
"' .
    esc(getInterestLevelName($ci['interest_level'])) .
    '",
"' .
    esc(mb_strtoupper($ci['region_short_title'])) .
    '", 
"' .
    $buttons .
    '" ],'; ?>

<?php endforeach; ?>
<?php endif; ?>

];



$(document).ready(function() {


new DataTable('#customerInterestsDatatable', {
    columns: [
        { title: '<?= lang('Clients.labelClientNameOrPerson') ?>' },
        { title: '<?= lang('Clients.phone') ?>' },
        { title: '<?= lang('Items.labelItemName') ?>' },
        { title: '<?= lang('Items.itemQuantity') ?>' },
        { title: '<?= lang('Clients.labelCustomerInterestLevel') ?>' },
        { title: '<?= lang('Regions.regionName') ?>' },
        { title: '<?= lang('Items.labelAction') ?>' }
    ],
    layout: {
            topEnd: 'pageLength',
        topStart: {
            search: {
                placeholder: 'Search'
            }
        },

    },
    autoWidth: false,
    data: dataSetCustomerInterests
});

});



</script>


<?php $this->endSection() ?>