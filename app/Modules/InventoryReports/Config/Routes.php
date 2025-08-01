<?php

    // Inventory Reports Group
    // Assuming your InventoryReports controller is in App\Controllers
    // You might also add Bonfire's 'auth' filter or a custom 'permission' filter here
    $routes->group(ADMIN_AREA, ['namespace' => 'App\Modules\InventoryReports\Controllers'], static function ($routes) {
    // Main report dashboard page
    // This will load the initial view with all the HTMX placeholders
    $routes->match(['GET', 'POST'],'reports/inventory', 'InventoryReportsController::list', ['as' => 'inventoryreport-list']);

    // HTMX Endpoints for Chart Data
    // These routes will be called by HTMX requests from the frontend to fetch specific chart data as JSON.
    $routes->get('reports/inventory/get-inventory-value-trend-chart-data', 'InventoryReportsController::getInventoryValueTrendChartData');

    $routes->get('reports/inventory/get-stock-quantity-trend-chart-data-by-category', 'InventoryReportsController::getStockQuantityTrendChartDataByCategory');
    $routes->get('reports/inventory/get-current-stock-by-category-chart-data', 'InventoryReportsController::getCurrentStockByCategoryChartData');
    $routes->get('reports/inventory/get-top-10-items-by-quantity-out-chart-data', 'InventoryReportsController::getTop10ItemsByQuantityOutChartData');
    $routes->get('reports/inventory/get-low-stock-items-by-category-chart-data', 'InventoryReportsController::getLowStockItemsByCategoryChartData');
    $routes->get('reports/inventory/get-inventory-value-distribution-by-category-chart-data', 'InventoryReportsController::getInventoryValueDistributionByCategoryChartData');

    $routes->get('reports/inventory/get-transaction-count-distribution-by-category-chart-data', 'InventoryReportsController::getTransactionCountDistributionByCategoryChartData');

    $routes->get('reports/inventory/get-stock-quantity-by-category-chart-data', 'InventoryReportsController::getStockQuantityByCategoryChartData');
    $routes->get('reports/inventory/get-top-used-spare-parts-chart-data', 'InventoryReportsController::getTopUsedSparePartsChartData');
    $routes->get('reports/inventory/get-low-stock-items-count-by-category-chart-data', 'InventoryReportsController::getLowStockItemsCountByCategoryChartData');
    $routes->get('reports/inventory/get-inventory-value-distribution-by-category-chart-data', 'InventoryReportsController::getInventoryValueDistributionByCategoryChartData');
    $routes->get('reports/inventory/get-inventory-quantity-distribution-by-item-condition-chart-data', 'InventoryReportsController::getInventoryQuantityDistributionByItemConditionChartData');

    // HTMX Endpoints for Table Data
    // These routes will be called by HTMX requests to fetch specific table data as HTML partials.
    $routes->get('reports/inventory/get-current-stock-table-data', 'InventoryReportsController::getCurrentStockTableData');
    
    $routes->get('reports/inventory/low-stock-items', 'InventoryReportsController::lowStockList', ['as' => 'low-stock-report-list']);
    $routes->get('reports/inventory/get-low-stock-table-data', 'InventoryReportsController::getLowStockTableData');



    // --- NEW ROUTES FOR SLOW-MOVING STOCK REPORT ---
    $routes->get('reports/inventory/slow-moving-items', 'InventoryReportsController::slowMovingList', ['as' => 'slow-moving-report-list']);
    $routes->get('reports/inventory/get-slow-moving-table-data', 'InventoryReportsController::getSlowMovingTableData');    

    $routes->get('reports/inventory/transaction-history', 'InventoryReportsController::transactionHistoryList', ['as' => 'transaction-history-list']);
    $routes->get('reports/inventory/get-transaction-history-data', 'InventoryReportsController::getTransactionHistoryTableData');    


/*
    $routes->get('reports/inventory/get-low-stock-items-table-data', 'InventoryReportsController::getLowStockItemsTableData');
    $routes->get('reports/inventory/get-slow-moving-idle-stock-table-data', 'InventoryReportsController::getSlowMovingIdleStockTableData');
    $routes->get('reports/inventory/get-inventory-transaction-history-table-data', 'InventoryReportsController::getInventoryTransactionHistoryTableData');
    $routes->get('reports/inventory/get-spare-parts-usage-by-vehicle-table-data', 'InventoryReportsController::getSparePartsUsageByVehicleTableData');
*/

    // Add other HTMX endpoints for any other reports (column charts, pie charts, detail lists) here
    // as you implement them.
});