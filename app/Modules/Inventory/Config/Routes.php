<?php
/**
 * @var CodeIgniter\Router\RouteCollection $routes
 */
$routes->group(ADMIN_AREA, ['namespace' => 'App\Modules\Inventory\Controllers'], static function ($routes) {


    // --- Warehouses Master Routes (TEKHAF v3.0 / HTMX) ---
    $routes->group('inventory/warehouses', static function ($routes) {
        $routes->get('/', 'WarehousesController::index', ['as' => 'warehouses-list']);
        $routes->get('get-table-data', 'WarehousesController::getTableData', ['as' => 'warehouse-table-data']);
        $routes->get('new', 'WarehousesController::new', ['as' => 'warehouse-new']);
        $routes->get('edit/(:num)', 'WarehousesController::edit/$1', ['as' => 'warehouse-edit']);
        $routes->post('save', 'WarehousesController::save', ['as' => 'warehouse-save']);
        $routes->post('toggle-status/(:num)', 'WarehousesController::toggleStatus/$1', ['as' => 'warehouse-toggle-status']);
        $routes->delete('delete/(:num)', 'WarehousesController::delete/$1', ['as' => 'warehouse-delete']);
        $routes->get('show/(:num)', 'WarehousesController::show/$1', ['as' => 'warehouse-show']);
    });

    // --- Stock Transfers Master Routes (TEKHAF v3.0 / HTMX) ---
    $routes->group('inventory/stock-transfers', static function ($routes) {
        $routes->get('/', 'StockTransfersController::index', ['as' => 'stock-transfers-list']);
        $routes->get('get-table-data', 'StockTransfersController::getTableData', ['as' => 'stock-transfer-table-data']);
        $routes->get('create', 'StockTransfersController::create', ['as' => 'stock-transfer-create']);
        $routes->post('store', 'StockTransfersController::store', ['as' => 'stock-transfer-store']);
        $routes->get('edit/(:segment)', 'StockTransfersController::edit/$1', ['as' => 'stock-transfer-edit']);
        $routes->post('update/(:num)', 'StockTransfersController::update/$1', ['as' => 'stock-transfer-update']);
        $routes->get('show/(:segment)', 'StockTransfersController::show/$1', ['as' => 'stock-transfer-show']);
        $routes->get('print/(:segment)', 'StockTransfersController::print/$1', ['as' => 'stock-transfer-print']);
        $routes->get('hash/(:segment)', 'StockTransfersController::showByHash/$1', ['as' => 'stock-transfer-show-hash']);
        $routes->match(['get', 'post'], 'add-item-row', 'StockTransfersController::addItemRow', ['as' => 'stock-transfer-add-item-row']);
        $routes->get('searchItems', 'StockTransfersController::searchItems', ['as' => 'stock-transfer-search-items']);
        $routes->get('searchItems/', 'StockTransfersController::searchItems');
        $routes->get('getItemDetails', 'StockTransfersController::getItemDetails', ['as' => 'stock-transfer-get-item-details']);
        $routes->get('getItemDetails/', 'StockTransfersController::getItemDetails');
        

        // HTMX modal
        $routes->get('approval-modal/(:segment)', 'StockTransfersController::approvalModal/$1', ['as' => 'stock-transfer-approval-modal']);        
        $routes->get('status-modal/(:num)', 'StockTransfersController::statusModal/$1', ['as' => 'stock-transfer-status-modal']);
        $routes->post('submit-approval/(:num)', 'StockTransfersController::submitApproval/$1', ['as' => 'stock-transfer-submit-approval']);

        $routes->post('approve/(:num)', 'StockTransfersController::approve/$1', ['as' => 'stock-transfer-approve']);
        $routes->post('return-draft/(:num)', 'StockTransfersController::returnDraft/$1', ['as' => 'stock-transfer-return-draft']);
        $routes->post('reject/(:num)', 'StockTransfersController::reject/$1', ['as' => 'stock-transfer-reject']);
        $routes->post('dispatch/(:num)', 'StockTransfersController::dispatch/$1', ['as' => 'stock-transfer-dispatch']);
        $routes->post('receive/(:num)', 'StockTransfersController::receive/$1', ['as' => 'stock-transfer-receive']);
        $routes->delete('delete/(:num)', 'StockTransfersController::delete/$1', ['as' => 'stock-transfer-delete']);
    });

});


