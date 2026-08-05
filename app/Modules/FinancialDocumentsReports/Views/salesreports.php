<?php $this->extend('master'); ?>
<?php $this->section('main'); ?>

<x-page-head>
<div class="row align-items-center mb-4">
    <div class="col">
        <h2><?= lang('FinancialDocumentsReports.salesReportTitle') ?></h2>
    </div>
    <div class="col-auto">
        <form action="<?= site_url(ADMIN_AREA . '/reports/sales') ?>" method="post">
            <?= csrf_field() ?>
            <div class="input-group">
                <span class="input-group-text"><i class="fa-solid fa-calendar"></i></span>
                <input type="text" class="form-control" name="start_date" id="start_date" placeholder="Start date" readonly required value="<?= old('start_date', $startDate ?? '') ?>">
                <span class="input-group-text">to</span>
                <input type="text" class="form-control" name="end_date" id="end_date" placeholder="End date" readonly required value="<?= old('end_date', $endDate ?? '') ?>">
                <button type="submit" class="btn btn-primary"><i class="fa-solid fa-chart-line"></i> <?= lang('FinancialDocumentsReports.generateReport') ?></button>
            </div>
        </form>
    </div>
</div>
</x-page-head>

<!-- Summary Cards -->
<div class="row mb-3">
    <div class="col-12 col-lg-6 col-xl mb-3">
        <div class="card">
            <div class="card-body">
                <h6 class="card-title"><?= lang('FinancialDocumentsReports.labelPast7Days') ?><br/><br/>
                    <span class="h2">
                        <?= short_number($past7DaysCount ?? 0) ?> <?= lang('FinancialDocumentsReports.verticalBar') ?> <?= short_number($past7DaysSum ?? 0) ?>
                    </span>
                </h6>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-6 col-xl mb-3">
        <div class="card">
            <div class="card-body">
                <h6 class="card-title"><?= lang('FinancialDocumentsReports.labelPast30Days') ?><br/><br/>
                    <span class="h2">
                        <?= short_number($past30DaysCount ?? 0) ?> <?= lang('FinancialDocumentsReports.verticalBar') ?> <?= short_number($past30DaysSum ?? 0) ?>
                    </span>
                </h6>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-6 col-xl mb-3">
        <div class="card">
            <div class="card-body">
                <h6 class="card-title"><?= esc($rangeLabel ?? 'Past 90 Days') ?> (<?= $startDate ?? '' ?> to <?= $endDate ?? '' ?>)<br/><br/>
                    <span class="h2">
                        <?= short_number($past90DaysCount ?? 0) ?> <?= lang('FinancialDocumentsReports.verticalBar') ?> <?= short_number($past90DaysSum ?? 0) ?>
                    </span>
                </h6>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Sales by Amount Over Time -->
    <div class="col-md-7">
        <x-admin-box>
            <h5><i class="fas fa-chart-line fa-fw mr-1"></i> <?= lang('FinancialDocumentsReports.salesInvoicesByAmountOverTime') ?> (<?= esc($rangeLabel ?? '') ?>)</h5>
            <div class="d-md-flex">
                <div class="p-1 flex-fill" style="overflow: hidden">              
                    <div id="sales_invoices_by_amount_overtime_line_chart" style="min-height: 450px; width: 100%;"></div>
                </div>
            </div>
        </x-admin-box>
    </div>

    <!-- Sales by Quantity Over Time -->
    <div class="col-md-5">
        <x-admin-box>
            <h5><i class="fas fa-chart-line fa-fw mr-1"></i> <?= lang('FinancialDocumentsReports.salesInvoicesByQuantityOverTime') ?> (<?= esc($rangeLabel ?? '') ?>)</h5>
            <div class="d-md-flex">
                <div class="p-1 flex-fill" style="overflow: hidden">              
                    <div id="sales_invoices_by_quantity_overtime_line_chart" style="min-height: 450px; width: 100%;"></div>
                </div>
            </div>
        </x-admin-box>
    </div>

    <!-- Top Performing Products -->
    <div class="col-md-6">
        <x-admin-box>
            <h5><i class="fas fa-chart-column fa-fw mr-1"></i> <?= lang('FinancialDocumentsReports.topPerformingProductsByAmount') ?> (<?= esc($rangeLabel ?? '') ?>)</h5>
            <div class="d-md-flex">
                <div class="p-1 flex-fill" style="overflow: hidden">              
                    <div id="top_performing_products_by_revenue_potential_column_chart" style="min-height: 450px; width: 100%;"></div>
                </div>
            </div>
        </x-admin-box>
    </div>

    <!-- Sales by Region -->
    <div class="col-md-6">
        <x-admin-box>
            <h5><i class="fas fa-chart-column fa-fw mr-1"></i> <?= lang('FinancialDocumentsReports.salesInvoicesInEachRegion') ?> (<?= esc($rangeLabel ?? '') ?>)</h5>
            <div class="d-md-flex">
                <div class="p-1 flex-fill" style="overflow: hidden">              
                    <div id="sales_invoices_generated_in_each_region_column_chart" style="min-height: 450px; width: 100%;"></div>
                </div>
            </div>
        </x-admin-box>
    </div>

    <!-- Sales Distribution by Category -->
    <div class="col-md-6">
        <x-admin-box>
            <h5><i class="fas fa-chart-pie fa-fw mr-1"></i> <?= lang('FinancialDocumentsReports.salesDistributionByCategory') ?> (<?= esc($rangeLabel ?? '') ?>)</h5>
            <p><?= esc($rangeLabel ?? '') ?> (<?= $startDate ?? '' ?> to <?= $endDate ?? '' ?>)</p>
            <div class="d-md-flex">
                <div class="p-1 flex-fill" style="overflow: hidden">              
                    <div id="sales_by_category_donut_chart" style="min-height: 420px; width: 100%;"></div>                        
                </div>
            </div>
        </x-admin-box>

        <!-- Sales Analysis by Client -->
        <?php if (isset($client) && isset($salesDataByCategory)): ?>
        <x-admin-box>
            <h5><i class="fas fa-table fa-fw mr-1"></i> Sales analysis: <?= $client->title ?? 'No data' ?></h5>
            <table class="table table-hover">
                <thead>
                    <tr style="background-color: #f2f2f2;">
                        <th style="padding: 10px; text-align: left;">Item Category</th>
                        <th style="padding: 10px; text-align: right;">Sales Amount (ETB)</th>
                        <th style="padding: 10px; text-align: right;">Percentage</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $totalSum = array_sum(array_column($salesDataByCategory, 'total_sales'));
                    foreach($salesDataByCategory as $row): 
                        $percentage = ($totalSum > 0) ? ($row['total_sales'] / $totalSum) * 100 : 0;
                    ?>
                    <tr>
                        <td style="padding: 8px;"><?= mb_strtoupper(str_replace('_', ' ', $row['category'])) ?></td>
                        <td style="padding: 8px; text-align: right;"><?= number_format($row['total_sales'], 2) ?></td>
                        <td style="padding: 8px; text-align: right;"><?= number_format($percentage, 2) ?>%</td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr style="font-weight: bold; background-color: #eee;">
                        <td style="padding: 10px;">TOTAL</td>
                        <td style="padding: 10px; text-align: right;"><?= number_format($totalSum, 2) ?></td>
                        <td style="padding: 10px; text-align: right;">100.00%</td>
                    </tr>
                </tfoot>
            </table>
        </x-admin-box>
        <?php endif; ?>
    </div>

    <!-- Sales Distribution by Customer -->
    <div class="col-md-6">
        <x-admin-box>
            <h5><i class="fas fa-chart-pie fa-fw mr-1"></i> <?= lang('FinancialDocumentsReports.salesDistributionByCustomer') ?> (<?= esc($rangeLabel ?? '') ?>)</h5>
            <p><?= esc($rangeLabel ?? '') ?> (<?= $startDate ?? '' ?> to <?= $endDate ?? '' ?>)</p>
            <div class="d-md-flex">
                <div class="p-1 flex-fill" style="overflow: hidden">              
                    <div id="sales_by_customer_donut_chart" style="min-height: 420px; width: 100%;"></div>                        
                </div>
            </div>
        </x-admin-box>

        <!-- Sales by Client Pie Chart -->
        <?php if (isset($client) && isset($salesDataByCategory)): ?>
        <x-admin-box>
            <h5><i class="fas fa-chart-pie fa-fw mr-1"></i> Sales analysis: <?= $client->title ?? 'No data' ?></h5>
            <div class="d-md-flex">
                <div class="p-1 flex-fill" style="overflow: hidden">              
                    <div id="sales_by_client_pie_chart" style="min-height: 420px; width: 100%;"></div>                        
                </div>
            </div>
        </x-admin-box>
        <?php endif; ?>
    </div>

    <!-- Monthly Comparison -->
    <div class="col-md-6">
        <x-admin-box>
            <h5><i class="fas fa-chart-column fa-fw mr-1"></i> <?= lang('FinancialDocumentsReports.monthlySalesInvoiceGenerationComparison') ?> (<?= esc($rangeLabel ?? '') ?>)</h5>
            <p><?= esc($rangeLabel ?? '') ?> (<?= $startDate ?? '' ?> to <?= $endDate ?? '' ?>)</p>
            <div id="monthly_comparisons_of_sales_invoice_generation_column_chart" style="width: 100%; height: 450px;"></div>
        </x-admin-box>
    </div>
</div>

<!-- Top Performing Products by Category - Simplified Version -->
<div class="row">
    <div class="col-12">
        <x-admin-box>
            <h5><i class="fas fa-table fa-fw mr-1"></i> <?= lang('FinancialDocumentsReports.topPerformingProductsByCategory') ?></h5>
            <p><?= esc($rangeLabel ?? 'Past 3 Months') ?> (<?= $startDate ?? '' ?> to <?= $endDate ?? '' ?>)</p>
            
            <?php if (isset($topPerformingProductsByCategory) && !empty($topPerformingProductsByCategory)): ?>
                <div class="table-responsive">
                    <table class="table table-hover table-sm">
                        <thead>
                            <tr>
                                <th><?= lang('FinancialDocumentsReports.category') ?></th>
                                <th><?= lang('FinancialDocumentsReports.itemName') ?></th>
                                <th class="text-end"><?= lang('FinancialDocumentsReports.totalQuantity') ?></th>
                                <th class="text-end"><?= lang('FinancialDocumentsReports.sales') ?></th>
                                <th class="text-end"><?= lang('FinancialDocumentsReports.averagePrice') ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $grandTotalSales = 0;
                            foreach ($topPerformingProductsByCategory as $category => $items): 
                                if (!empty($items)):
                                    $categoryTotal = array_sum(array_column($items, 'revenue_potential'));
                                    $grandTotalSales += $categoryTotal;
                            ?>
                                <?php foreach ($items as $index => $item): ?>
                                    <tr>
                                        <?php if ($index === 0): // Merge category cells for the first row ?>
                                            <td rowspan="<?= count($items) ?>" class="fw-bold"><?= ucfirst(esc($category)) ?></td>
                                        <?php endif; ?>
                                        <td><?= esc($item['title'] ?? '') ?></td>
                                        <td class="text-end"><?= number_format($item['total_quantity'] ?? 0) ?></td>
                                        <td class="text-end"><?= number_format($item['revenue_potential'] ?? 0, 2) ?></td>
                                        <td class="text-end"><?= number_format($item['avg_selling_price'] ?? 0, 2) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                                <!-- Category Total Row -->
                                <tr class="fw-bold">
                                    <td colspan="3" class="text-end"><?= lang('FinancialDocumentsReports.totalSales') ?></td>
                                    <td class="text-end"><?= number_format($categoryTotal, 2) ?></td>
                                    <td></td>
                                </tr>
                            <?php 
                                endif;
                            endforeach; 
                            ?>
                            <!-- Grand Total Row -->
                            <tr class="fw-bold" style="background-color: #f8f9fa;">
                                <td colspan="3" class="text-end"><?= lang('FinancialDocumentsReports.grandTotal') ?></td>
                                <td class="text-end"><?= number_format($grandTotalSales, 2) ?></td>
                                <td></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="alert alert-info">
                    <?= lang('FinancialDocumentsReports.noDataAvailableForTheSelectedPeriod') ?>
                </div>
            <?php endif; ?>
        </x-admin-box>
    </div>
</div>

<?php $this->endSection(); ?>

<?php $this->section('scripts'); ?>
<!-- Google Charts -->
<script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>

<!-- Flatpickr for date inputs -->
<script>
    flatpickr("#start_date", {
        enableTime: false,
        dateFormat: "Y-m-d",
        minDate: "",
        maxDate: "<?= $today ?? date('Y-m-d') ?>",
        disableMobile: "true",
        "locale": {
            "firstDayOfWeek": 1 
        },
    });

    flatpickr("#end_date", {
        enableTime: false,
        dateFormat: "Y-m-d",
        minDate: "",
        maxDate: "<?= $today ?? date('Y-m-d') ?>",
        disableMobile: "true",
        "locale": {
            "firstDayOfWeek": 1 
        },
    });
</script>

<!-- Sales by Amount Over Time -->
<script>
    google.charts.load('current', {'packages': ['line']});
    google.charts.setOnLoadCallback(drawQuoteChart);

    function drawQuoteChart() {
        var data = google.visualization.arrayToDataTable(<?= $financialDocumentLineChartData ?? '[]' ?>);

        var options = {
            chart: {
                title: '<?= lang('FinancialDocumentsReports.salesInvoicesByAmountOverTime') ?>',
                subtitle: '<?= lang('FinancialDocumentsReports.totalAmountByDate') ?>'
            },
            width: '100%',
            height: 430,
            legend: { position: "none" },
            series: {
                0: { color: '#3366CC' }
            },                
            hAxis: {
                title: ''
            },
            vAxis: {
                title: '<?= lang('FinancialDocumentsReports.labelAmount') ?>'
            }
        };

        var chart = new google.charts.Line(document.getElementById('sales_invoices_by_amount_overtime_line_chart'));
        chart.draw(data, google.charts.Line.convertOptions(options));
    }

    $(window).resize(function(){
        drawQuoteChart();
    });
</script>

<!-- Sales by Quantity Over Time -->
<script>
    google.charts.load('current', {'packages': ['line']});
    google.charts.setOnLoadCallback(drawQuoteTrendByQuantityChart);

    function drawQuoteTrendByQuantityChart() {
        var data = google.visualization.arrayToDataTable(<?= $financialDocumentTrendByQuantityChartData ?? '[]' ?>);

        var options = {
            chart: {
                title: '<?= lang('FinancialDocumentsReports.salesInvoicesByQuantityOverTime') ?>',
                subtitle: '<?= lang('FinancialDocumentsReports.totalQuantityByDate') ?>'
            },
            width: '100%',
            height: 430,
            legend: { position: "none" },
            series: {
                0: { color: '#3366CC' }
            },                
            hAxis: {
                title: ''
            },
            vAxis: {
                title: '<?= lang('FinancialDocumentsReports.quantity') ?>'
            }
        };

        var chart = new google.charts.Line(document.getElementById('sales_invoices_by_quantity_overtime_line_chart'));
        chart.draw(data, google.charts.Line.convertOptions(options));
    }

    $(window).resize(function(){
        drawQuoteTrendByQuantityChart();
    });
</script>

<!-- Top Performing Products -->
<script>
    google.charts.load('current', {'packages':['bar']});
    google.charts.setOnLoadCallback(drawTopPerformingProductsStuff);

    function drawTopPerformingProductsStuff() {
        var data = new google.visualization.arrayToDataTable([
            ['<?= lang('FinancialDocumentsReports.item') ?>', '<?= lang('FinancialDocumentsReports.sales') ?>'],
            <?php if (!empty($topPerformingProducts)): ?>
                <?php foreach ($topPerformingProducts as $top): ?>
                    ['<?= esc($top['title']) ?>', <?= esc($top['revenue_potential'] ?? 0) ?>],
                <?php endforeach; ?>
            <?php endif; ?>
        ]);

        var options = {
            title: '<?= lang('FinancialDocumentsReports.topPerformingProductsByRevenuePotential') ?>',
            width: 'auto',
            legend: { position: 'none' },
            series: {
                0: { color: '#3366CC' }
            },
            bars: 'horizontal',  
            axes: {
                x: {
                    0: { side: 'top', label: '<?= lang('FinancialDocumentsReports.sales') ?>'}  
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
</script>

<!-- Sales by Region -->
<script>
    google.charts.load('current', {'packages':['bar']});
    google.charts.setOnLoadCallback(drawQuotesAmountGeneratedPerRegion);

    function drawQuotesAmountGeneratedPerRegion() {
        var data = new google.visualization.arrayToDataTable([
            ['<?= lang('FinancialDocumentsReports.region') ?>', '<?= lang('FinancialDocumentsReports.sales') ?>'],
            <?php if (!empty($salesAmountsPerRegion)): ?>
                <?php foreach ($salesAmountsPerRegion as $perRegion): ?>
                    ['<?= esc(mb_strtoupper($perRegion['region_name'] ?? '')) ?>', <?= esc($perRegion['total_amount'] ?? 0) ?>],
                <?php endforeach; ?>
            <?php endif; ?>
        ]);

        var options = {
            title: '<?= lang('FinancialDocumentsReports.topPerformingProductsByAmount') ?>',
            width: 'auto',
            legend: { position: 'none' },
            series: {
                0: { color: '#3366CC' }
            },
            bars: 'horizontal',  
            axes: {
                x: {
                    0: { side: 'top', label: '<?= lang('FinancialDocumentsReports.sales') ?>'}  
                }
            },
            bar: { groupWidth: "90%" }
        };

        var chart = new google.charts.Bar(document.getElementById('sales_invoices_generated_in_each_region_column_chart'));
        chart.draw(data, options);
    };

    $(window).resize(function(){
        drawQuotesAmountGeneratedPerRegion();
    });
</script>

<!-- Monthly Comparison -->
<script>
    google.charts.load('current', {'packages':['bar']});
    google.charts.setOnLoadCallback(drawChart);

    function drawChart() {
        var data = google.visualization.arrayToDataTable([
            ['Month', 'Sales'],
            <?php if (!empty($monthlySalesComparison)): ?>
                <?php foreach ($monthlySalesComparison as $monthlySalesComparisonRow): ?>
                    ['<?= esc($monthlySalesComparisonRow['month'] ?? '') ?>', <?= esc($monthlySalesComparisonRow['total_amount'] ?? 0) ?>],
                <?php endforeach; ?>
            <?php endif; ?>
        ]);

        var options = {
            chart: {
                title: ' ',
                subtitle: '',
            },
            legend: { position: 'none' },
            series: {
                0: { color: '#3366CC' }
            }
        };

        var chart = new google.charts.Bar(document.getElementById('monthly_comparisons_of_sales_invoice_generation_column_chart'));
        chart.draw(data, google.charts.Bar.convertOptions(options));
    }
</script>

<!-- Sales Distribution by Category -->
<script>
    google.charts.load("current", {packages:["corechart"]});
    google.charts.setOnLoadCallback(drawChartSalesDistributionByCategory);

    function drawChartSalesDistributionByCategory() {
        var data = google.visualization.arrayToDataTable([
            ['Category', 'Sales'],
            <?php if (!empty($salesAmountsPerCategory)): ?>
                <?php foreach ($salesAmountsPerCategory as $r): ?>
                    ['<?= esc(mb_strtoupper($r->category_type ?? '')) ?>', <?= esc($r->total_amount ?? 0) ?>],
                <?php endforeach; ?>
            <?php endif; ?>
        ]);

        var options = {
            title: '',
            pieHole: 0.4,
            chartArea: {width: '80%', height: '70%'},
        };

        var chart = new google.visualization.PieChart(document.getElementById('sales_by_category_donut_chart'));
        chart.draw(data, options);
    }

    $(window).resize(function(){
        drawChartSalesDistributionByCategory();
    });
</script>

<!-- Sales Distribution by Customer -->
<script>
    google.charts.load("current", {packages:["corechart"]});
    google.charts.setOnLoadCallback(drawChartSalesDistributionByCustomer);

    function drawChartSalesDistributionByCustomer() {
        var data = google.visualization.arrayToDataTable([
            ['Customer', 'Sales'],
            <?php if (!empty($salesAmountsPerCustomer)): ?>
                <?php foreach ($salesAmountsPerCustomer as $sapc): ?>
                    ['<?= esc(mb_strtoupper($sapc->customer_name ?? '')) ?>', <?= esc($sapc->total_amount ?? 0) ?>],
                <?php endforeach; ?>
            <?php endif; ?>
        ]);

        var options = {
            title: '',
            pieHole: 0.4,
            chartArea: {width: '80%', height: '70%'},
        };

        var chart = new google.visualization.PieChart(document.getElementById('sales_by_customer_donut_chart'));
        chart.draw(data, options);
    }

    $(window).resize(function(){
        drawChartSalesDistributionByCustomer();
    });
</script>

<!-- Sales by Client -->
<?php if (isset($salesDataByCategory) && !empty($salesDataByCategory)): ?>
<script>
    google.charts.load('current', {'packages':['corechart']});
    google.charts.setOnLoadCallback(drawSalesByClientChart);

    function drawSalesByClientChart() {
        var data = google.visualization.arrayToDataTable([
            ['Category', 'Sales Amount'],
            <?php foreach($salesDataByCategory as $row): ?>
                ['<?= esc(mb_strtoupper($row['category'] ?? '')) ?>', <?= esc($row['total_sales'] ?? 0) ?>],
            <?php endforeach; ?>
        ]);

        var options = {
            title: '',
            pieHole: 0.4,
            legend: { position: 'right', alignment: 'center' },
            pieStartAngle: 0
        };

        var chart = new google.visualization.PieChart(document.getElementById('sales_by_client_pie_chart'));
        chart.draw(data, options);
    }
</script>
<?php endif; ?>

<?php $this->endSection(); ?>