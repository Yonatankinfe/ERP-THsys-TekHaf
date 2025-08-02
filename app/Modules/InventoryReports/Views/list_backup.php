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


    <!-- Report content start here -->
    <div id="report-content">
        <div class="row">

          <?= $this->include('App\Modules\InventoryReports\Views\_list') ?>

        </div>    
    </div>


<div class="row">

<div class="col-12 col-lg-7">
<x-admin-box>


        <h5><i class="fas fa-chart-line fa-fw mr-1"></i> Inventory value trend over time (<?= esc($rangeLabel) ?>)</h5>
        <div id="inventory_value_trend_chart_div"
             hx-get="<?= $adminLink . 'get-inventory-value-trend-chart-data' ?>?start_date=<?= esc($startDate) ?>&end_date=<?= esc($endDate) ?>"
             hx-trigger="load, reload-charts from:body"
             hx-swap="innerHTML"
             hx-indicator="#inventory-value-trend-spinner"
             class="min-h-300px d-flex justify-content-center align-items-center" style="min-height: 470px; width: 100%;">
            <div id="inventory-value-trend-spinner" class="spinner-border text-primary" role="status" style="display: none;">
                <span class="visually-hidden">Loading chart data...</span>
            </div>
        </div>     
        
</x-admin-box>

<x-admin-box>
    <h5><i class="fas fa-chart-column fa-fw mr-1"></i> Current stock quantity by category</h5>
    <div id="current_stock_by_category_chart_div"
         hx-get="<?= $adminLink . 'get-current-stock-by-category-chart-data' ?>"
         hx-trigger="load, reload-charts from:body"
         hx-swap="innerHTML"
         hx-indicator="#current-stock-category-spinner"
         class="min-h-470px d-flex justify-content-center align-items-center" style="min-height: 470px; width: 100%;">
        <div id="current-stock-category-spinner" class="spinner-border text-info" role="status" style="display: none;">
            <span class="visually-hidden">Loading chart data...</span>
        </div>
    </div>
</x-admin-box>


</div>

<div class="col-12 col-lg-5">

  <x-admin-box>
    
    <h5><i class="fas fa-chart-line fa-fw mr-1"></i> Stock quantity trend for key product categories (<?= esc($rangeLabel) ?>)</h5>

        <div id="stock_quantity_trend_by_category_chart_div"
             hx-get="<?= $adminLink . 'get-stock-quantity-trend-chart-data-by-category' ?>?start_date=<?= esc($startDate) ?>&end_date=<?= esc($endDate) ?>"
             hx-trigger="load, reload-charts from:body"
             hx-swap="innerHTML"
             hx-indicator="#stock-quantity-trend-spinner"
             class="min-h-470px d-flex justify-content-center align-items-center" style="min-height: 470px; width: 100%;">
            <div id="stock-quantity-trend-spinner" class="spinner-border text-success" role="status" style="display: none;">
                <span class="visually-hidden">Loading chart data...</span>
            </div>
        </div>


    </x-admin-box>

</div>

    <div class="col-12 col-lg-6">
        <x-admin-box>
                    <h5><i class="fas fa-chart-column fa-fw mr-1"></i> Top 10 most sold/quantity out items (<?= esc($rangeLabel) ?>)</h5>
                    <p><?= esc($rangeLabel) ?> (<?= $startDate ?> to <?= $endDate ?>)</p>
                    <div id="top_10_quantity_out_items_chart_div"
                         hx-get="<?= $adminLink . 'get-top-10-items-by-quantity-out-chart-data' ?>?start_date=<?= esc($startDate) ?>&end_date=<?= esc($endDate) ?>"
                         hx-trigger="load, reload-charts from:body"
                         hx-swap="innerHTML"
                         hx-indicator="#top-10-items-spinner"
                         class="min-h-470px d-flex justify-content-center align-items-center" style="min-height: 470px; width: 100%;">
                        <div id="top-10-items-spinner" class="spinner-border text-warning" role="status" style="display: none;">
                            <span class="visually-hidden">Loading chart data...</span>
                        </div>
                    </div>
        </x-admin-box>
    </div>

<div class="col-12 col-lg-6">
        <x-admin-box>
                    <h5><i class="fas fa-exclamation-triangle fa-fw mr-1"></i> Low stock items count by category</h5>
                    <div id="low_stock_items_by_category_chart_div"
                         hx-get="<?= $adminLink . 'get-low-stock-items-by-category-chart-data' ?>"
                         hx-trigger="load, reload-charts from:body"
                         hx-swap="innerHTML"
                         hx-indicator="#low-stock-category-spinner"
                         class="min-h-470px d-flex justify-content-center align-items-center" style="min-height: 510px; width: 100%;">
                        <div id="low-stock-category-spinner" class="spinner-border text-danger" role="status" style="display: none;">
                            <span class="visually-hidden">Loading chart data...</span>
                        </div>
                    </div>
        </x-admin-box>
</div> 


 <div class="col-12 col-lg-6">
                <x-admin-box>
                    <h5><i class="fas fa-chart-pie fa-fw mr-1"></i> Inventory value distribution by category</h5>
                    <div id="inventory_value_distribution_chart_div"
                         hx-get="<?= $adminLink . 'get-inventory-value-distribution-by-category-chart-data' ?>"
                         hx-trigger="load, reload-charts from:body"
                         hx-swap="innerHTML"
                         hx-indicator="#inventory-value-distribution-spinner"
                         class="min-h-400px d-flex justify-content-center align-items-center" style="min-height: 400px; width: 100%;">
                        <div id="inventory-value-distribution-spinner" class="spinner-border text-secondary" role="status" style="display: none;">
                            <span class="visually-hidden">Loading chart data...</span>
                        </div>
                    </div>
                </x-admin-box>
</div>


<div class="col-12 col-lg-6">
                <x-admin-box>
                    <h5><i class="fas fa-chart-pie fa-fw mr-1"></i> Transaction count distribution by category (<?= esc($rangeLabel) ?>)</h5>
                    <div id="transaction_count_distribution_by_category_chart_div"
                         hx-get="<?= $adminLink . 'get-transaction-count-distribution-by-category-chart-data' ?>?start_date=<?= esc($startDate) ?>&end_date=<?= esc($endDate) ?>"
                         hx-trigger="load, reload-charts from:body"
                         hx-swap="innerHTML"
                         hx-indicator="#transaction-count-category-spinner"
                         class="min-h-400px d-flex justify-content-center align-items-center" style="min-height: 400px; width: 100%;">
                        <div id="transaction-count-category-spinner" class="spinner-border text-success" role="status" style="display: none;">
                            <span class="visually-hidden">Loading chart data...</span>
                        </div>
                    </div>
                </x-admin-box>
</div>


<div class="col-lg-4">
    <h4>Current stock levels</h4>
</div>
<div class="col-lg-8 text-end">
    <a href="<?= $adminLink . 'low-stock-items' ?>" class="btn btn-warning btn-sm text-decoration-none me-2 mb-2">
        <i class="fas fa-exclamation-triangle me-2"></i> View low stock items
    </a>
    <a href="<?= $adminLink . 'slow-moving-items' ?>" class="btn btn-warning btn-sm text-decoration-none me-2 mb-2">
        <i class="fas fa-hourglass-half me-2"></i> Slow-moving items
    </a>

    <a href="<?= $adminLink . 'transaction-history' ?>" class="btn btn-warning btn-sm text-decoration-none mb-2">
        <i class="fas fa-history me-2"></i> Transaction history
    </a>
</div>


<div class="col-12">
    <x-admin-box>
         
         <p><?= esc($rangeLabel) ?> (<?= $startDate ?> to <?= $endDate ?>)</p>
         
        <div id="current_stock_table_div"
             hx-get="<?= $adminLink . 'get-current-stock-table-data' ?>"
             hx-trigger="load, reload-charts from:body"
             hx-swap="innerHTML"
             hx-indicator="#current-stock-spinner">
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

    google.charts.load('current', {'packages':['corechart','line', 'table', 'bar']});

    // Global variables to store chart instances and data
    let inventoryValueTrendChart;
    let stockQuantityTrendByCategoryChart;
    let currentStockByCategoryChart;
    let top10ItemsByQuantityOutChart;
    let lowStockItemsByCategoryChart;
    let inventoryValueDistributionChart;
    let transactionCountDistributionByCategoryChart;

    let inventoryValueTrendData;
    let stockQuantityTrendByCategoryData;
    let currentStockByCategoryData;
    let top10ItemsByQuantityOutData;
    let lowStockItemsByCategoryData;
    let inventoryValueDistributionData;
    let transactionCountDistributionByCategoryData;
     // Global variable for DataTable instance
    let currentStockDataTable; // NEW DATATABLE VARIABLE
    


    document.addEventListener('htmx:afterSwap', function(event) {
        const targetId = event.detail.target.id;
        try {
            // *** IMPORTANT CHANGE HERE ***
            // Explicitly handle the table div first, as it receives HTML
            if (targetId === 'current_stock_table_div') {
                // If a DataTable instance already exists, destroy it before re-initializing
                if ($.fn.DataTable.isDataTable('#currentStockTable')) {
                    currentStockDataTable.destroy();
                }
                // Initialize the DataTable after the new HTML is swapped
                // Use a slight delay to ensure the DOM is fully updated
                setTimeout(() => {
                    currentStockDataTable = $('#currentStockTable').DataTable({
                        
                        responsive: true, // Enable responsive design for the table
                        
                        // --- NEW DATATABLES BUTTONS CONFIGURATION ---
                        //dom: 'Bfrtip', // 'B' for Buttons, 'f' for filter, 'r' for processing, 't' for table, 'i' for info, 'p' for pagination
                        // --- NEW DATATABLES LAYOUT CONFIGURATION ---
                        layout: {
                            topStart: {
                                search: {
                                    placeholder: '<?= lang('MaintenanceReports.searchPlaceholder') ?? 'Search...' ?>' // Use lang for search placeholder, with a fallback
                                }
                            },
                            topEnd: [ 'pageLength', 'buttons' ], // pageLength and buttons on the right top
                            bottomStart: 'info', // Info on the left bottom
                            bottomEnd: 'paging' // Pagination on the right bottom
                        },

                        order: [
                                [ 1, 'asc' ]                    
                        ],

                        buttons: [
                            {
                                extend: 'excelHtml5',
                                text: '<i class="fa fa-file-excel"></i> Export to Excel', // Icon and text for the button
                                title: 'Current Stock Detail List', // Title of the Excel file
                                className: 'btn btn-success btn-sm me-1', // Bootstrap button styling
                                exportOptions: {
                                    columns: ':visible' // Only export visible columns
                                }
                            },
                            
                             {
                                extend: 'print',
                                text: '<i class="fa fa-print"></i> Print',
                                title: 'Current Stock Detail List',
                                className: 'btn btn-secondary btn-sm me-1',
                                exportOptions: {
                                    columns: ':visible'
                                }
                            }
                            // You can add more buttons here, e.g., 'pdfHtml5', 'copyHtml5'
                        ]
                        // --- END NEW DATATABLES BUTTONS CONFIGURATION ---
                    });
                }, 0); // 0ms delay, or slightly more if issues arise
            } 
            // Now, handle the chart divs, which expect JSON
            else if (event.detail.xhr.getResponseHeader('Content-Type')?.includes('application/json')) {
                const chartData = JSON.parse(event.detail.xhr.responseText); // Only parse JSON here

                if (targetId === 'inventory_value_trend_chart_div') {
                    inventoryValueTrendData = google.visualization.arrayToDataTable(chartData);
                    drawInventoryValueTrendChart();
                } else if (targetId === 'stock_quantity_trend_by_category_chart_div') {
                    stockQuantityTrendByCategoryData = google.visualization.arrayToDataTable(chartData);
                    drawStockQuantityTrendByCategoryChart();
                } else if (targetId === 'current_stock_by_category_chart_div') {
                    currentStockByCategoryData = google.visualization.arrayToDataTable(chartData);
                    drawCurrentStockByCategoryChart();
                } else if (targetId === 'top_10_quantity_out_items_chart_div') {
                    top10ItemsByQuantityOutData = google.visualization.arrayToDataTable(chartData);
                    drawTop10ItemsByQuantityOutChart();
                } else if (targetId === 'low_stock_items_by_category_chart_div') {
                    lowStockItemsByCategoryData = google.visualization.arrayToDataTable(chartData);
                    drawLowStockItemsByCategoryChart();
                } else if (targetId === 'inventory_value_distribution_chart_div') {
                    inventoryValueDistributionData = google.visualization.arrayToDataTable(chartData);
                    drawInventoryValueDistributionByCategoryChart();
                } else if (targetId === 'transaction_count_distribution_by_category_chart_div') {
                    transactionCountDistributionByCategoryData = google.visualization.arrayToDataTable(chartData);
                    drawTransactionCountDistributionByCategoryChart();
                }
            }
        } catch (e) {
            console.error("Error in htmx:afterSwap for target " + targetId + ":", e);
        }
    });

    // Function to draw Inventory Value Trend Chart
    function drawInventoryValueTrendChart() {
        const chartDiv = document.getElementById('inventory_value_trend_chart_div');
        if (!chartDiv || !inventoryValueTrendData) return;

        var options = {
            title: ' ',
            curveType: 'function',
            legend: { position: 'bottom' },
            hAxis: {
                title: 'Date',
                format: 'MMM dd, yyyy'
            },
            vAxis: {
                title: 'Inventory Value (ETB)',
                format: 'currency',
                minValue: 0,
                viewWindow: { min: 0 }
            },
            pointSize: 5,
            tooltip: { isHtml: true },
            series: { 0: { color: '#4285F4' } },
            width: '100%',
            height: '100%',
            chartArea: { left: '10%', top: '10%', width: '80%', height: '70%' }
        };

        if (!inventoryValueTrendChart) {
            inventoryValueTrendChart = new google.visualization.LineChart(chartDiv);
        }
        inventoryValueTrendChart.draw(inventoryValueTrendData, options);
    }

    // Function to draw Stock Quantity Trend by Category Chart
    function drawStockQuantityTrendByCategoryChart() {
        const chartDiv = document.getElementById('stock_quantity_trend_by_category_chart_div');
        if (!chartDiv || !stockQuantityTrendByCategoryData) return;

        let minQuantity = Infinity;
        for (let i = 1; i < stockQuantityTrendByCategoryData.getNumberOfRows(); i++) {
            for (let j = 1; j < stockQuantityTrendByCategoryData.getNumberOfColumns(); j++) {
                if (stockQuantityTrendByCategoryData.getValue(i, j) < minQuantity) {
                    minQuantity = stockQuantityTrendByCategoryData.getValue(i, j);
                }
            }
        }
        let adjustedMinValue = Math.max(0, minQuantity - 10);

        var options = {
            title: ' ',
            curveType: 'function',
            legend: { position: 'bottom' },
            hAxis: {
                title: 'Date',
                format: 'MMM dd, yyyy'
            },
            vAxis: {
                title: 'Total quantity',
                minValue: adjustedMinValue,
                viewWindow: { min: adjustedMinValue }
            },
            pointSize: 5,
            tooltip: { isHtml: true },
            width: '100%',
            height: '100%',
            chartArea: { left: '10%', top: '10%', width: '80%', height: '70%' }
        };

        if (!stockQuantityTrendByCategoryChart) {
            stockQuantityTrendByCategoryChart = new google.visualization.LineChart(chartDiv);
        }
        stockQuantityTrendByCategoryChart.draw(stockQuantityTrendByCategoryData, options);
    }

    
    // Function to draw Current Stock Quantity by Category Chart (Material Column Chart)
    function drawCurrentStockByCategoryChart() {
    const chartDiv = document.getElementById('current_stock_by_category_chart_div');
    if (!chartDiv || !currentStockByCategoryData) return;

    var options = {
        // Material charts often place titles in HTML, or you can use options.title
        // If you want a title, uncomment below:
        // title: 'Current Stock Quantity by Category', // Chart title
        chart: { // Material chart options are nested under 'chart' or 'bars'
            title: 'Current stock quantity by category', // For Material charts, title goes here
            subtitle: 'Total items currently in stock for each category' // Optional subtitle
        },
        legend: { position: 'none' }, // No legend needed for single series columns
        bars: 'vertical', // This explicitly makes it a vertical column chart
        // hAxis settings for Material Chart (now under axes.x)
        axes: {
            x: {
                title: 'Product category',
                titleTextStyle: { color: '#333' }
            },
            y: { // vAxis settings for Material Chart (now under axes.y)
                title: 'Total quantity',
                minValue: 0,
                viewWindow: { min: 0 }
            }
        },
        bar: { groupWidth: '80%' }, // Make bars wider (this option is still valid)
        width: '100%',
        height: '100%',
        chartArea: { left: '15%', top: '10%', width: '70%', height: '70%' }, // Adjust as needed
        colors: ['#3366CC'] // Material blue color for bars (optional)
    };

    if (!currentStockByCategoryChart) {
        // Use google.charts.Column for a Material Design Column Chart
        currentStockByCategoryChart = new google.charts.Bar(chartDiv);
    }
    currentStockByCategoryChart.draw(currentStockByCategoryData, options);
}


    // Draw Top 10 Most Sold/Quantity Out Items Chart
    function drawTop10ItemsByQuantityOutChart() {
        const chartDiv = document.getElementById('top_10_quantity_out_items_chart_div');
        if (!chartDiv || !top10ItemsByQuantityOutData) return;

        var options = {
            chart: {
                title: 'Top 10 most sold/quantity out items',
                subtitle: 'Based on total quantity moved out in the <?= esc($rangeLabel) ?>'
            },
            legend: { position: 'none' },
            bars: 'horizontal', // Use horizontal bars as item names can be long
            axes: {
                x: {
                    title: 'Total quantity out',
                    minValue: 0,
                    viewWindow: { min: 0 }
                },
                y: {
                    title: 'Item',
                    titleTextStyle: { color: '#333' }
                }
            },
            bar: { groupWidth: '75%' },
            width: '100%',
            height: '100%',
            chartArea: { left: '25%', top: '10%', width: '70%', height: '70%' }, // Adjust left for item names
            colors: ['#FFC107'] // A warning/orange color
        };
        
        // Material Bar chart (google.charts.Bar) is by default horizontal.
        // It's good for ranking lists.
        if (!top10ItemsByQuantityOutChart) {
            top10ItemsByQuantityOutChart = new google.charts.Bar(chartDiv);
        }
        top10ItemsByQuantityOutChart.draw(top10ItemsByQuantityOutData, options);
    }


    // Draw Low stock items count by category Chart (Material Column Chart)
    function drawLowStockItemsByCategoryChart() {
        const chartDiv = document.getElementById('low_stock_items_by_category_chart_div');
        if (!chartDiv || !lowStockItemsByCategoryData) return;

        var options = {
            chart: {
                title: 'Low stock items count by category',
                subtitle: 'Number of items below minimum stock level per category'
            },
            legend: { position: 'none' },
            bars: 'vertical',
            axes: {
                x: { title: 'Product category', titleTextStyle: { color: '#333' } },
                y: { title: 'Number of low stock items', minValue: 0, viewWindow: { min: 0 } }
            },
            bar: { groupWidth: '80%' },
            width: '100%',
            height: '100%',
            chartArea: { left: '15%', top: '10%', width: '70%', height: '70%' },
            colors: ['#B71C1C']  // A distinct color (Dark Red)
        };

        if (!lowStockItemsByCategoryChart) {
            lowStockItemsByCategoryChart = new google.charts.Bar(chartDiv);
        }
        lowStockItemsByCategoryChart.draw(lowStockItemsByCategoryData, options);
    }

    // NEW FUNCTION: Draw Inventory Value Distribution by Category Chart (Pie Chart)
    function drawInventoryValueDistributionByCategoryChart() {
        const chartDiv = document.getElementById('inventory_value_distribution_chart_div');
        if (!chartDiv || !inventoryValueDistributionData) return;

        var options = {
            title: '', // Standard Pie Chart title
            is3D: false, // Make it a 3D pie chart (optional)
            pieHole: 0.4, // Make it a donut chart (optional, 0.4 is a good value)
            pieSliceText: 'percentage', // Show percentage on slices
            // You can customize colors here if needed
            // colors: ['#4285F4', '#DB4437', '#F4B400', '#0F9D58', '#673AB7'], 
            //legend: { position: 'labeled' }, // Show labels next to slices, or 'right'
            width: '100%',
            height: '100%',
            chartArea: { left: '10%', top: '10%', width: '90%', height: '70%' } // Adjust for labels
        };

        if (!inventoryValueDistributionChart) {
            inventoryValueDistributionChart = new google.visualization.PieChart(chartDiv);
        }
        inventoryValueDistributionChart.draw(inventoryValueDistributionData, options);
    }    


    // NEW FUNCTION: Draw Transaction Count Distribution by Category Chart (Pie Chart)
    function drawTransactionCountDistributionByCategoryChart() {
        const chartDiv = document.getElementById('transaction_count_distribution_by_category_chart_div');
        if (!chartDiv || !transactionCountDistributionByCategoryData) return;

        var options = {
            title: ' ',
            is3D: false, // Optional: make it 3D
            pieHole: 0.4, // Optional: make it a donut chart
            pieSliceText: 'percentage', // Show percentage on slices
            //legend: { position: 'labeled' }, // Show labels next to slices, or 'right'
            width: '100%',
            height: '100%',
            chartArea: { left: '10%', top: '10%', width: '90%', height: '70%' }
            // You can customize colors here if needed
            // colors: ['#4CAF50', '#FF9800', '#2196F3', '#E91E63', '#607D8B'], 
        };

        if (!transactionCountDistributionByCategoryChart) {
            transactionCountDistributionByCategoryChart = new google.visualization.PieChart(chartDiv);
        }
        transactionCountDistributionByCategoryChart.draw(transactionCountDistributionByCategoryData, options);
    } 



    // --- RESPONSIVE CODE ---
    let resizeTimer;
    window.addEventListener('resize', function() {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(function() {
            if (inventoryValueTrendData) { drawInventoryValueTrendChart(); }
            if (stockQuantityTrendByCategoryData) { drawStockQuantityTrendByCategoryChart(); }
            if (currentStockByCategoryData) { drawCurrentStockByCategoryChart(); }
            if (top10ItemsByQuantityOutData) { drawTop10ItemsByQuantityOutChart(); }
            if (lowStockItemsByCategoryData) { drawLowStockItemsByCategoryChart(); }
            if (inventoryValueDistributionData) { drawInventoryValueDistributionByCategoryChart(); }
            if (transactionCountDistributionByCategoryData) { drawTransactionCountDistributionByCategoryChart(); } // NEW CHART REDRAW
        }, 250);
    });

    google.charts.setOnLoadCallback(function() {
        if (inventoryValueTrendData) { drawInventoryValueTrendChart(); }
        if (stockQuantityTrendByCategoryData) { drawStockQuantityTrendByCategoryChart(); }
        if (currentStockByCategoryData) { drawCurrentStockByCategoryChart(); }
        if (top10ItemsByQuantityOutData) { drawTop10ItemsByQuantityOutChart(); }
        if (lowStockItemsByCategoryData) { drawLowStockItemsByCategoryChart(); }
        if (inventoryValueDistributionData) { drawInventoryValueDistributionByCategoryChart(); }
        if (transactionCountDistributionByCategoryData) { drawTransactionCountDistributionByCategoryChart(); } // NEW CHART INITIAL DRAW
    });

     
  // Initial DataTables load for when the page first loads with content
    $(document).ready(function() {
        // If the table div is already populated (e.g., on first page load without HTMX filtering)
        // Check if the table element actually exists inside the div before trying to initialize
        if ($('#current_stock_table_div').find('#currentStockTable').length > 0) {
             
             currentStockDataTable = $('#currentStockTable').DataTable({                
                responsive: true,
                // No need for paging, searching, ordering, info here, as layout handles them
                layout: {
                    topStart: {
                        search: {
                            placeholder: '<?= lang('MaintenanceReports.searchPlaceholder') ?? 'Search...' ?>'
                        }
                    },
                    topEnd: [ 'pageLength', 'buttons' ],
                    bottomStart: 'info',
                    bottomEnd: 'paging'
                },

                order: [
                                [ 1, 'asc' ]                    
                        ],
                
               
                buttons: [
                    {
                        extend: 'excelHtml5',
                        text: '<i class="fa fa-file-excel"></i> Export to Excel',
                        title: 'Current stock detail list',
                        className: 'btn btn-success btn-sm me-1',
                        exportOptions: {
                            columns: ':visible'
                        }
                    },
                    {
                        extend: 'csvHtml5',
                        text: '<i class="fa fa-file-csv"></i> Export to CSV',
                        title: 'Current stock detail list',
                        className: 'btn btn-info btn-sm me-1',
                        exportOptions: {
                            columns: ':visible'
                        }
                    },
                     {
                        extend: 'print',
                        text: '<i class="fa fa-print"></i> Print',
                        title: 'Current stock detail list',
                        className: 'btn btn-secondary btn-sm me-1',
                        exportOptions: {
                            columns: ':visible'
                        }
                    }
                ]
            });
        }
    });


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