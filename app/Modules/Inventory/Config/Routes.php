<?php
/**
 * @var CodeIgniter\Router\RouteCollection $routes
 */
$routes->group(ADMIN_AREA, ['namespace' => 'App\Modules\Inventory\Controllers'], static function ($routes) {

    // --- Stock Transfer Voucher Master Routes ---
    $routes->group('inventory/stock-transfer', static function ($routes) {

        $routes->match(['GET', 'POST'],'/', 'StockTransferController::list', ['as' => 'stocktransfer-list']);
        $routes->get('show/(:any)', 'StockTransferController::show/$1', ['as' => 'stocktransfer-show']);
        $routes->match(['GET', 'POST'], 'new', 'StockTransferController::create', ['as' => 'stocktransfer-new']);
        $routes->post('add-item-row', 'StockTransferController::addItemRow');
        $routes->post('save', 'StockTransferController::save', ['as' => 'stocktransfer-save']);
        $routes->get('edit/(:any)', 'StockTransferController::edit/$1', ['as' => 'stocktransfer-edit']);
        $routes->get('review/(:any)', 'StockTransferController::review/$1', ['as' => 'stocktransfer-review']);

        // Utility routes (search, data fetching, validation)
        $routes->get('search/(:any)', 'StockTransferController::search/$1');
        $routes->get('get-data', 'StockTransferController::getStockTransferData');
        $routes->post('validateField/(:any)', 'StockTransferController::validateField/$1');

    });    


    // --- Warehouse Locations Master Routes ---
    $routes->group('inventory/warehouse-locations', static function ($routes) {

        $routes->match(['GET', 'POST'],'/', 'WarehouseLocationsController::list', ['as' => 'warehouselocations-list']);
        $routes->get('show/(:any)', 'WarehouseLocationsController::show/$1', ['as' => 'warehouselocation-show']);
        $routes->match(['GET', 'POST'], 'new', 'WarehouseLocationsController::create', ['as' => 'warehouselocation-new']);
        $routes->post('save', 'WarehouseLocationsController::save');
        $routes->get('edit/(:any)', 'WarehouseLocationsController::edit/$1', ['as' => 'warehouselocation-edit']);

        // Utility routes (search, data fetching, validation)
        $routes->get('search/(:any)', 'WarehouseLocationsController::search/$1');
        $routes->get('get-data', 'WarehouseLocationsController::getWarehouseLocationsData');
        $routes->post('validateField/(:any)', 'WarehouseLocationsController::validateField/$1');

    });    
    
    
    
});
