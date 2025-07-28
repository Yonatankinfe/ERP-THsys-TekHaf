<?php $this->extend('master'); ?>

<?php $this->section('main'); ?>

<x-page-head>
<div class="row align-items-center mb-4">
    <div class="col">
        <h2><?= lang('InventoryReports.pageTitle') ?></h2>
    </div>
    <div class="col-auto">
        <form hx-get="<?= site_url(ADMIN_AREA . '/reports/inventory') ?>" hx-target="#report-content" hx-swap="outerHTML" hx-push-url="true" class="d-flex">

            <div class="input-group">
                <span class="input-group-text"><i class="fa-solid fa-calendar"></i></span>
                <input type="text" class="form-control" name="start_date" id="start_date" placeholder="Start date" required value="<?= esc($startDate) ?>">
                <span class="input-group-text">to</span>
                <input type="text" class="form-control" name="end_date" id="end_date" placeholder="End date" required value="<?= old('end_date', $endDate ?? '') ?>">
                <button type="submit" class="btn btn-primary"><i class="fa-solid fa-chart-line"></i> <?= lang('InventoryReports.generateReport') ?></button>
            </div>
        </form>
    </div>
</div>

</x-page-head>



<div class="row mb-3">

<div class="col-12 col-lg-6 col-xl mb-3">
<div class="card" >
<div class="card-body">
<h6 class="card-title">Value (<?= lang('InventoryReports.labelPast7Days') ?>)<br/><br/>
<span class="h2">
<?= number_format($past7DaysSum ?? 0, 2) ?>
</span>
</h6>
</div>
</div>
</div>

<div class="col-12 col-lg-6 col-xl mb-3">
<div class="card" >
<div class="card-body">
<h6 class="card-title"><?= lang('InventoryReports.labelPast30Days') ?><br/><br/>
<span class="h2">
<?= number_format($past7DaysSum ?? 0, 2) ?>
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
<?= number_format($past7DaysSum ?? 0, 2) ?>
</span>
</h6>
</div>
</div>
</div>

</div>


<div class="row">

<div class="col-12 col-lg-7">
<x-admin-box>
    <div id="report-content">

        <h5><i class="fas fa-chart-line fa-fw mr-1"></i> Inventory value trend over time (<?= esc($rangeLabel) ?>)</h5>
        <div id="inventory_value_trend_chart_div"
             hx-get="<?= $adminLink . 'get-inventory-value-trend-chart-data' ?>?start_date=<?= esc($startDate) ?>&end_date=<?= esc($endDate) ?>"
             hx-trigger="load, reload-charts from:body"
             hx-swap="innerHTML"
             hx-indicator="#inventory-value-trend-spinner"
             class="min-h-300px d-flex justify-content-center align-items-center">
            <div id="inventory-value-trend-spinner" class="spinner-border text-primary" role="status" style="display: none;">
                <span class="visually-hidden">Loading chart data...</span>
            </div>
        </div>     
        </div>
</x-admin-box>

</div>

<div class="col-12 col-lg-5">

  <x-admin-box>
    
    <h5><i class="fas fa-chart-line fa-fw mr-1"></i> Current stock levels (<?= esc($rangeLabel) ?>)</h5>
        <div id="current_stock_table_div"
             hx-get="<?= $adminLink . 'get-current-stock-table-data' ?>"
             hx-trigger="load"
             hx-swap="innerHTML"
             hx-indicator="#current-stock-spinner"
             class="min-h-200px d-flex justify-content-center align-items-center">
            <div id="current-stock-spinner" class="spinner-border text-secondary" role="status" style="display: none;">
                <span class="visually-hidden">Loading table data...</span>
            </div>
        </div>
    </x-admin-box>

</div>

</div>





<?php $this->endSection() ?>



<?php $this->section('scripts') ?>


<script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
<script type="text/javascript">
    google.charts.load('current', {'packages':['corechart', 'table']}); // Load 'table' package for table reports

    // This listener will draw charts when the HTMX content is swapped.
    // We'll map div IDs to drawing functions.
    document.addEventListener('htmx:afterSwap', function(event) {
        const targetId = event.detail.target.id;
        try {
            const chartData = JSON.parse(event.detail.xhr.responseText);

            if (targetId === 'inventory_value_trend_chart_div') {
                drawInventoryValueTrendChart(chartData);
            }
            // Add more conditions for other charts:
            // else if (targetId === 'other_chart_div') {
            //     drawOtherChart(chartData);
            // }
            // For tables, you might render HTML directly from the backend
            // else if (targetId === 'current_stock_table_div') {
            //     // No chart drawing, backend directly renders HTML table
            // }

        } catch (e) {
            console.warn("No JSON data found or error parsing for " + targetId + ":", e);
            // This is expected for HTML table responses, but useful for debugging chart data.
        }
    });

    // Function to draw Inventory Value Trend Chart
    function drawInventoryValueTrendChart(chartData) {
        // Ensure the chart_div is not empty or contains old content
        const chartDiv = document.getElementById('inventory_value_trend_chart_div');
        if (!chartDiv) return; // Exit if div not found

        var data = google.visualization.arrayToDataTable(chartData);

        var options = {
            title: ' ',
            curveType: 'function',
            legend: { position: 'bottom' },
            hAxis: {
                title: 'Date',
                format: 'MMM dd, yyyy'
            },
            vAxis: {
                title: 'Inventory value (ETB)',
                format: 'currency'
            },
            pointSize: 5,
            tooltip: { isHtml: true },
            series: {
                0: { color: '#3366CC' }
            }
        };

        var chart = new google.visualization.LineChart(chartDiv);
        chart.draw(data, options);
    }

    // You would define other chart drawing functions here, e.g.:
    // function drawStockQuantityByCategoryChart(chartData) { ... }
    // function drawTopUsedSparePartsChart(chartData) { ... }

    // For table reports, your HTMX endpoint will return rendered HTML directly.
    // Example controller method for table data (in InventoryReports controller)
    /*
    public function getCurrentStockTableData()
    {
        $inventoryReportsModel = model($this->modelPrefix . 'InventoryReportsModel');
        $data['items'] = $inventoryReportsModel->getCurrentStockDetailList();
        return view('reports/partials/current_stock_table', $data); // Create this partial view
    }
    */

    // Example partial view: app/Views/reports/partials/current_stock_table.php
    /*
    <table class="table table-striped table-bordered">
        <thead>
            <tr>
                <th>Code</th>
                <th>Item Name</th>
                <th>Category</th>
                <th>Brand</th>
                <th>Current Qty</th>
                <th>Unit Price</th>
                <th>Total Value</th>
                <th>Location</th>
                <th>Min Stock</th>
                <th>Reorder Qty</th>
                <th>Last Incoming</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($items)): ?>
                <?php foreach ($items as $item): ?>
                    <tr>
                        <td><?= esc($item->code) ?></td>
                        <td><?= esc($item->title) ?></td>
                        <td><?= esc($item->category) ?></td>
                        <td><?= esc($item->brand_name) ?></td>
                        <td><?= esc($item->current_quantity) ?></td>
                        <td><?= esc(number_format($item->price, 2)) ?></td>
                        <td><?= esc(number_format($item->total_value, 2)) ?></td>
                        <td><?= esc($item->location) ?></td>
                        <td><?= esc($item->minimum_stock) ?></td>
                        <td><?= esc($item->reorder_quantity) ?></td>
                        <td><?= esc($item->last_incoming_date) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="11" class="text-center">No current stock items found.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
    */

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



</script>

<?php $this->endSection() ?>