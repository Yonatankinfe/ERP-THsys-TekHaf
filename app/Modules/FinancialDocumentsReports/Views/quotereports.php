<?php $this->extend('master'); ?>

<?php $this->section('main'); ?>

<?php $this->section('scripts') ?>
<script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
<?php $this->endSection() ?>

<x-page-head>
<div class="row align-items-center mb-4">
    <div class="col">
        <h2><?= lang('FinancialDocumentsReports.quoteName') ?></h2>
    </div>
    <div class="col-auto">
        <form action="<?= site_url(ADMIN_AREA . '/reports/proformas') ?>" method="post">
            <div class="input-group">
                <span class="input-group-text"><i class="fa-solid fa-calendar"></i></span>
                <input type="text" class="form-control" name="start_date" id="start_date" placeholder="Start date" required value="<?= old('start_date', $startDate ?? '') ?>">
                <span class="input-group-text">to</span>
                <input type="text" class="form-control" name="end_date" id="end_date" placeholder="End date" required value="<?= old('end_date', $endDate ?? '') ?>">
                <button type="submit" class="btn btn-primary"><i class="fa-solid fa-chart-line"></i> <?= lang('FinancialDocumentsReports.generateReport') ?></button>
            </div>
        </form>
    </div>
</div>

</x-page-head>

<div class="row mb-3">

<div class="col-12 col-lg-6 col-xl mb-3">
<div class="card" >
<div class="card-body">
<h6 class="card-title"><?= lang('FinancialDocumentsReports.labelPast7Days') ?><br/><br/>
<span class="h2">
<?= short_number($past7DaysCount) ?> <?= lang('FinancialDocumentsReports.verticalBar') ?> <?= short_number($past7DaysSum) ?>
</span>
</h6>
</div>
</div>
</div>

<div class="col-12 col-lg-6 col-xl mb-3">
<div class="card" >
<div class="card-body">
<h6 class="card-title"><?= lang('FinancialDocumentsReports.labelPast30Days') ?><br/><br/>
<span class="h2">
<?= short_number($past30DaysCount) ?> <?= lang('FinancialDocumentsReports.verticalBar') ?> <?= short_number($past30DaysSum) ?>
</span>
</h6>
</div>
</div>
</div>

<div class="col-12 col-lg-6 col-xl mb-3">
<div class="card" >
<div class="card-body">
<h6 class="card-title"><?= esc($rangeLabel) ?> (<?= $startDate ?> to <?= $endDate ?>)<br/><br/>
<span class="h2">
<?= short_number($past90DaysCount) ?> <?= lang('FinancialDocumentsReports.verticalBar') ?> <?= short_number($past90DaysSum) ?>
</span>
</h6>
</div>
</div>
</div>

</div>

<div class="row">

<div class="col-md-7">
<x-admin-box>
<h5><i class="fas fa-chart-line fa-fw mr-1"></i> <?= lang('FinancialDocumentsReports.proformaInvoicesByAmountOverTime') ?> (<?= esc($rangeLabel) ?>)</h5>
<div class="d-md-flex">
<div class="p-1 flex-fill" style="overflow: hidden">              
<div id="proforma_invoices_by_amount_overtime_line_chart" style="min-height: 450px; width: 100%;"></div>
</div>
</div>
</x-admin-box>
</div>


<div class="col-md-5">
<x-admin-box>
<h5><i class="fas fa-chart-line fa-fw mr-1"></i> <?= lang('FinancialDocumentsReports.proformaInvoicesByQuantityOverTime') ?> (<?= esc($rangeLabel) ?>)</h5>
<div class="d-md-flex">
<div class="p-1 flex-fill" style="overflow: hidden">              
<div id="proforma_invoices_by_quantity_overtime_line_chart" style="min-height: 450px; width: 100%;"></div>
</div>
</div>
</x-admin-box>
</div>

<div class="col-md-6">
<x-admin-box>
<h5><i class="fas fa-chart-column fa-fw mr-1"></i> <?= lang('FinancialDocumentsReports.topPerformingProductsByRevenuePotential') ?> (<?= esc($rangeLabel) ?>)</h5>
<p><?= esc($rangeLabel) ?> (<?= $startDate ?> to <?= $endDate ?>)</p>
<div class="d-md-flex">
<div class="p-1 flex-fill" style="overflow: hidden">              
<div id="top_performing_products_by_revenue_potential_column_chart" style="min-height: 450px; width: 100%;"></div>
</div>
</div>
</x-admin-box>
</div>

<div class="col-md-6">
<x-admin-box>
<h5><i class="fas fa-chart-column fa-fw mr-1"></i> <?= lang('FinancialDocumentsReports.proformaInvoicesGeneratedInEachRegion') ?> (<?= esc($rangeLabel) ?>)</h5>
<p><?= esc($rangeLabel) ?> (<?= $startDate ?> to <?= $endDate ?>)</p>
<div class="d-md-flex">
<div class="p-1 flex-fill" style="overflow: hidden">              
<div id="proforma_invoices_generated_in_each_region_column_chart" style="min-height: 450px; width: 100%;"></div>
</div>
</div>
</x-admin-box>
</div>

<div class="col-md-6">
<x-admin-box>
<h5><i class="fas fa-chart-column fa-fw mr-1"></i> <?= lang('FinancialDocumentsReports.proformaInvoicesGeneratedPerUser') ?> (<?= esc($rangeLabel) ?>)</h5>
<p><?= esc($rangeLabel) ?> (<?= $startDate ?> to <?= $endDate ?>)</p>
<div id="proforma_invoices_generated_per_user_column_chart" style="width: 100%; height: 450px;"></div>
</x-admin-box>
</div>

<div class="col-md-6">
<x-admin-box>
<h5><i class="fas fa-chart-column fa-fw mr-1"></i> <?= lang('FinancialDocumentsReports.monthlyComparisonsOfProformaInvoiceGeneration') ?> (<?= esc($rangeLabel) ?>)</h5>
<p><?= esc($rangeLabel) ?> (<?= $startDate ?> to <?= $endDate ?>)</p>
<div id="monthly_comparisons_of_proforma_invoice_generation_column_chart" style="width: 100%; height: 450px;"></div>

</x-admin-box>
</div>


<div class="col-md-6">
<x-admin-box>
<h5><i class="fas fa-table fa-fw mr-1"></i> <?= lang('FinancialDocumentsReports.topPerformingProductsByCategory') ?></h5>

<p><?= esc($rangeLabel) ?> (<?= $startDate ?> to <?= $endDate ?>)</p>
<div class="table-responsive">
<table class="table table-hover table-sm">
<thead class="table-light">
<tr>
<th><?= lang('FinancialDocumentsReports.category') ?></th>
 <th><?= lang('FinancialDocumentsReports.itemName') ?></th>
 <th><?= lang('FinancialDocumentsReports.totalQuantity') ?></th>
 <th><?= lang('FinancialDocumentsReports.revenuePotential') ?></th>
 <th><?= lang('FinancialDocumentsReports.averagePrice') ?></th>
</tr>
</thead>
 <tbody>
        <?php if (!empty($topPerformingProductsByCategory)): ?>
            <?php foreach ($topPerformingProductsByCategory as $category => $items): ?>
                <?php if (!empty($items)): ?>
                    <?php foreach ($items as $index => $item): ?>
                        <tr>
                            <?php if ($index === 0): // Merge category cells for the first row ?>
                                <td rowspan="<?= count($items) ?>"><?= ucfirst($category) ?></td>
                            <?php endif; ?>
                            <td><?= htmlspecialchars(mb_strtoupper($item['title'])) ?></td>
                            <td><?= number_format($item['total_quantity']) ?></td>
                            <td><?= number_format($item['revenue_potential'], 2) ?> </td>
                            <td><?= number_format($item['avg_selling_price'], 2) ?> </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="6" style="text-align: center;"><?= lang('FinancialDocumentsReports.noDataAvailableForTheSelectedPeriod') ?></td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>
</div>

</x-admin-box>
</div>


<div class="col-md-6">
<x-admin-box>
<h5><i class="fas fa-table fa-fw mr-1"></i> <?= lang('FinancialDocumentsReports.customerSegmentationReport') ?></h5>

<p><?= esc($rangeLabel) ?> (<?= $startDate ?> to <?= $endDate ?>)</p>
<div class="table-responsive">

<table class="table table-hover table-sm">
    <thead class="table-light">
        <tr>
            <th><?= lang('FinancialDocumentsReports.customerName') ?></th>
            <th><?= lang('FinancialDocumentsReports.totalQuantity') ?></th>
            <th><?= lang('FinancialDocumentsReports.totalProformasValue') ?></th>
            <th><?= lang('FinancialDocumentsReports.averageProformaValue') ?></th>
            <th><?= lang('FinancialDocumentsReports.totalSales') ?></th>
            <th><?= lang('FinancialDocumentsReports.proformaConversion') ?></th>
        </tr>
    </thead>
    <tbody>
        <?php if (!empty($customerSegmentationForQuotes)) : ?>
            <?php foreach ($customerSegmentationForQuotes as $row) : ?>
                <tr>
            <td><?= esc(mb_strtoupper($row['customer_name'])) ?></td>
            <td><?= esc($row['total_quotes']) ?></td>
            <td>$<?= number_format($row['total_quote_value'], 2) ?></td>
            <td>$<?= number_format($row['avg_quote_value'], 2) ?></td>
            <td><?= esc($row['total_sales']) ?></td> 
            <td><?= number_format($row['quote_conversion_rate'], 2) ?>%</td>
        </tr>
            <?php endforeach; ?>
        <?php else : ?>
            <tr>
                <td colspan="6"><?= lang('FinancialDocumentsReports.noDataAvailableForTheSelectedPeriod') ?></td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>

</div>

</x-admin-box>
</div>


</div>   

<?php $this->endSection() ?>


<?php $this->section('scripts') ?>

<script>

        google.charts.load('current', {'packages': ['line']});
        google.charts.setOnLoadCallback(drawQuoteChart);

        function drawQuoteChart() {
            var data = google.visualization.arrayToDataTable(<?= $financialDocumentLineChartData ?>);

            var options = {
                chart: {
                    title: '<?= lang('FinancialDocumentsReports.proformaInvoicesByAmountOverTime') ?>',
                    subtitle: '<?= lang('FinancialDocumentsReports.totalAmountByDate') ?>'
                },
                width: '100%',
                height: 430,
                legend: { position: "none" },
                series: {
                    0: { color: '#3366CC' } // Google Blue (#3366CC)
                }, 
                hAxis: {
                    title: ''
                },
                vAxis: {
                    title: '<?= lang('FinancialDocumentsReports.labelAmount') ?>'
                }
            };

            var chart = new google.charts.Line(document.getElementById('proforma_invoices_by_amount_overtime_line_chart'));

            chart.draw(data, google.charts.Line.convertOptions(options));
        }

          $(window).resize(function(){
          drawQuoteChart();
        });

</script>



<script>

        google.charts.load('current', {'packages': ['line']});
        google.charts.setOnLoadCallback(drawQuoteTrendByQuantityChart);

        function drawQuoteTrendByQuantityChart() {
            var data = google.visualization.arrayToDataTable(<?= $financialDocumentTrendByQuantityChartData ?>);

            var options = {
                chart: {
                    title: '<?= lang('FinancialDocumentsReports.proformaInvoicesByQuantityOverTime') ?>',
                    subtitle: '<?= lang('FinancialDocumentsReports.totalQuantityByDate') ?>'
                },
                width: '100%',
                height: 430,
                legend: { position: "none" },
                series: {
                    0: { color: '#3366CC' } // Google Blue (#3366CC)
                }, 
                hAxis: {
                    title: ''
                },
                vAxis: {
                    title: '<?= lang('FinancialDocumentsReports.quantity') ?>'
                }
            };

            var chart = new google.charts.Line(document.getElementById('proforma_invoices_by_quantity_overtime_line_chart'));

            chart.draw(data, google.charts.Line.convertOptions(options));
        }

          $(window).resize(function(){
          drawQuoteTrendByQuantityChart();
        });



    // Top-performing products/services by revenue potential (start)
      google.charts.load('current', {'packages':['bar']});
      google.charts.setOnLoadCallback(drawTopPerformingProductsStuff);

      function drawTopPerformingProductsStuff() {
        var data = new google.visualization.arrayToDataTable([
          ['<?= lang('FinancialDocumentsReports.item') ?>', '<?= lang('FinancialDocumentsReports.revenuePotential') ?>'],
          <?php foreach ($topPerformingProducts as $top) {
              echo "['" .
                  esc($top['title']) .
                  "', " .
                  esc($top['revenue_potential']) .
                  '],';
          } ?>
      
        ]);

        var options = {
          title: '<?= lang('FinancialDocumentsReports.topPerformingProductsByRevenuePotential') ?>',
          width: 'auto',
          legend: { position: 'none' },
          series: {
                    0: { color: '#3366CC' } // Google Blue (#3366CC)
                }, 
         
          bars: 'horizontal',  
          axes: {
            x: {
              0: { side: 'top', label: '<?= lang('FinancialDocumentsReports.revenuePotential') ?>'}  
            }
          },
          bar: { groupWidth: "90%" }
        };

        var chart = new google.charts.Bar(document.getElementById('top_performing_products_by_revenue_potential_column_chart'));
        chart.draw(data, options);
      };

      $(window).resize(function(){
          drawTopPerformingProductsStuff();
        });
      // Top-performing products/services by revenue potential (end)



      // Proforma invoices amount generated per region (Past 3 months) (start)
      google.charts.load('current', {'packages':['bar']});
      google.charts.setOnLoadCallback(drawQuotesAmountGeneratedPerRegion);

      function drawQuotesAmountGeneratedPerRegion() {
        var data = new google.visualization.arrayToDataTable([
          ['<?= lang('FinancialDocumentsReports.region') ?>', '<?= lang('FinancialDocumentsReports.revenuePotential') ?>'],
          <?php foreach ($quoteAmountsPerRegion as $perRegion) {
              echo "['" .
                  esc(mb_strtoupper($perRegion['region_name'])) .
                  "', " .
                  esc($perRegion['total_amount']) .
                  '],';
          } ?>
      
        ]);

        var options = {
          title: '<?= lang('FinancialDocumentsReports.topPerformingProductsByRevenuePotential') ?>',
          width: 'auto',
          legend: { position: 'none' },
          series: {
                    0: { color: '#3366CC' } // Google Blue (#3366CC)
                }, 
         
          bars: 'horizontal',  
          axes: {
            x: {
              0: { side: 'top', label: '<?= lang('FinancialDocumentsReports.revenuePotential') ?>'}  
            }
          },
          bar: { groupWidth: "90%" }
        };

        var chart = new google.charts.Bar(document.getElementById('proforma_invoices_generated_in_each_region_column_chart'));
        chart.draw(data, options);
      };

      $(window).resize(function(){
          drawQuotesAmountGeneratedPerRegion();
        });
      // Top-performing products/services by revenue potential (end)




</script>


<script>
      google.charts.load('current', {'packages':['bar']});
      google.charts.setOnLoadCallback(drawChart);

      function drawChart() {
        var data = google.visualization.arrayToDataTable([
          ['Month', 'Proformas'],
          <?php foreach ($monthlyProformaComparison as $monthlyProformaComparisonRow) {
              echo "['" .
                  esc($monthlyProformaComparisonRow['month']) .
                  "', " .
                  esc($monthlyProformaComparisonRow['total_amount']) .
                  '],';
          } ?>
        ]);

        var options = {
          chart: {
            title: ' ',
            subtitle: '',
          },
          legend: { position: 'none' },
          series: {
                    0: { color: '#3366CC' } // Google Blue (#3366CC)
                }
        };

        var chart = new google.charts.Bar(document.getElementById('monthly_comparisons_of_proforma_invoice_generation_column_chart'));

        chart.draw(data, google.charts.Bar.convertOptions(options));
      }
    </script>


    <script>
        
        // TProforma invoices generated by each user (start)
      google.charts.load('current', {'packages':['bar']});
      google.charts.setOnLoadCallback(drawTopPerformingProductsStuff);

      function drawTopPerformingProductsStuff() {
        var data = new google.visualization.arrayToDataTable([
          ['<?= lang('FinancialDocumentsReports.user') ?>', '<?= lang('FinancialDocumentsReports.revenuePotential') ?>'],
          <?php foreach ($proformaInvoicesByUser as $PIByUser) {
              echo "['" .
                  esc($PIByUser['full_name']) .
                  "', " .
                  esc($PIByUser['total_proforma_amount']) .
                  '],';
          } ?>
      
        ]);

        var options = {
          title: '<?= lang('FinancialDocumentsReports.topPerformingProductsByRevenuePotential') ?>',
          width: 'auto',
          legend: { position: 'none' },
          series: {
                    0: { color: '#3366CC' } // Google Blue (#3366CC)
                },          
          bars: 'horizontal',  
          axes: {
            x: {
              0: { side: 'top', label: '<?= lang('FinancialDocumentsReports.revenuePotential') ?>'}  
            }
          },
          bar: { groupWidth: "90%" }
        };

        var chart = new google.charts.Bar(document.getElementById('proforma_invoices_generated_per_user_column_chart'));
        chart.draw(data, options);
      };

      $(window).resize(function(){
          drawTopPerformingProductsStuff();
        });
      // Proforma invoices generated by each user (end)
    </script>




<script>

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

</script>


<?php $this->endSection() ?>