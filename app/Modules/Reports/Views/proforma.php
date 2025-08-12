<div class="row">
<div class="col-12 col-md-6 col-xl mb-3">
<div class="card border-0">
<div class="card-body">
<h6 class="card-title">
<span class="card-subtitle font-weight-light text-sm"><?= lang('FinancialDocuments.labelPast7Days') ?></span>  
<br>
<span class="h2"><?= short_number($past7DaysSum) ?></span>
</h6>
</div>
</div>
</div>
<div class="col-12 col-md-6 col-xl mb-3">
<div class="card border-0">
<div class="card-body">
<h6 class="card-title">
<span class="card-subtitle font-weight-light text-sm"><?= lang('FinancialDocuments.labelPast30Days') ?></span>  
<br>
<span class="h2"><?= short_number($past30DaysSum) ?></span>
</h6>
</div>
</div>
</div>
<div class="col-12 col-md-6 col-xl mb-3">
<div class="card border-0">
<div class="card-body">
<h6 class="card-title mb-1">
<span class="font-weight-light text-sm"><?= lang('FinancialDocuments.labelPast90Days') ?></span>
<br>
<span class="h2"><?= short_number($past90DaysSum) ?></span>
</h6>
</div>
</div>
</div>
</div>


<div id="financial_document_linechart_material" style="width: 100%; height: 430px;"></div>


  <script type="text/javascript">
        google.charts.load('current', {'packages': ['line']});
        google.charts.setOnLoadCallback(drawQuoteChart);

        function drawQuoteChart() {
            var data = google.visualization.arrayToDataTable(<?= $financialDocumentLineChartData ?>);

            var options = {
                chart: {
                    title: 'Proformas over time',
                    subtitle: 'Total amount by date'
                },
                width: '100%',
                height: 430,
                legend: { position: "none" },
                series: {
                    0: { color: '#3366CC' } // Google Blue (#3366CC)
                }, 
                hAxis: {
                    title: 'Date'
                },
                vAxis: {
                    title: 'Amount'
                }
            };

            var chart = new google.charts.Line(document.getElementById('financial_document_linechart_material'));

            chart.draw(data, google.charts.Line.convertOptions(options));
        }

          $(window).resize(function(){
          drawQuoteChart();
        });

    </script>    
