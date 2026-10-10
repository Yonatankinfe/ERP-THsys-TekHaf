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

    // --- Warehouses Master Routes (TEKHAF v3.0 / HTMX) ---
    $routes->group('inventory/warehouses', static function ($routes) {
        $routes->get('/', 'WarehousesController::index', ['as' => 'warehouses-list']);
        $routes->get('new', 'WarehousesController::new', ['as' => 'warehouse-new']);
        $routes->get('edit/(:num)', 'WarehousesController::edit/$1', ['as' => 'warehouse-edit']);
        $routes->post('save', 'WarehousesController::save', ['as' => 'warehouse-save']);
        $routes->post('toggle-status/(:num)', 'WarehousesController::toggleStatus/$1', ['as' => 'warehouse-toggle-status']);
        $routes->delete('delete/(:num)', 'WarehousesController::delete/$1', ['as' => 'warehouse-delete']);
        $routes->get('show/(:num)', 'WarehousesController::show/$1', ['as' => 'warehouse-show']);
    });

    // --- Stock Transfers Master Routes (TEKHAF v3.0 / HTMX) ---
    $routes->group('inventory/transfers', static function ($routes) {
        $routes->get('/', 'StockTransfersController::index', ['as' => 'stock-transfers-list']);
        $routes->get('create', 'StockTransfersController::create', ['as' => 'stock-transfer-create']);
        $routes->post('store', 'StockTransfersController::store', ['as' => 'stock-transfer-store']);
        $routes->get('edit/(:num)', 'StockTransfersController::edit/$1', ['as' => 'stock-transfer-edit']);
        $routes->post('update/(:num)', 'StockTransfersController::update/$1', ['as' => 'stock-transfer-update']);
        $routes->get('show/(:num)', 'StockTransfersController::show/$1', ['as' => 'stock-transfer-show']);
        $routes->match(['get', 'post'], 'add-item-row', 'StockTransfersController::addItemRow', ['as' => 'stock-transfer-add-item-row']);
        $routes->get('searchItems', 'StockTransfersController::searchItems', ['as' => 'stock-transfer-search-items']);
        $routes->get('searchItems/', 'StockTransfersController::searchItems');
        $routes->get('getItemDetails', 'StockTransfersController::getItemDetails', ['as' => 'stock-transfer-get-item-details']);
        $routes->get('getItemDetails/', 'StockTransfersController::getItemDetails');
        $routes->get('status-modal/(:num)', 'StockTransfersController::statusModal/$1', ['as' => 'stock-transfer-status-modal']);
        $routes->post('submit-approval/(:num)', 'StockTransfersController::submitApproval/$1', ['as' => 'stock-transfer-submit-approval']);
        $routes->post('approve/(:num)', 'StockTransfersController::approve/$1', ['as' => 'stock-transfer-approve']);
        $routes->post('reject/(:num)', 'StockTransfersController::reject/$1', ['as' => 'stock-transfer-reject']);
        $routes->post('dispatch/(:num)', 'StockTransfersController::dispatch/$1', ['as' => 'stock-transfer-dispatch']);
        $routes->post('receive/(:num)', 'StockTransfersController::receive/$1', ['as' => 'stock-transfer-receive']);
        $routes->delete('delete/(:num)', 'StockTransfersController::delete/$1', ['as' => 'stock-transfer-delete']);
    });

});


