<?php
/**
 * @var CodeIgniter\Router\RouteCollection $routes
 */
$routes->group(ADMIN_AREA, ['namespace' => 'App\Modules\InventoryTransactions\Controllers'], static function ($routes) {
    //  Manage InventoryTransactions
    $routes->match(['get', 'post'],'pages', 'InventoryTransactionsController::list', ['as' => 'pages-list']);
    $routes->get('pages/new', 'InventoryTransactionsController::create', ['as' => 'page-new']);
    $routes->post('pages/save', 'InventoryTransactionsController::save');
    $routes->get('pages/(:num)', 'InventoryTransactionsController::edit/$1', ['as' => 'page-edit']);
    $routes->get('pages/(:num)/delete', 'InventoryTransactionsController::delete/$1', ['as' => 'page-delete']);
    $routes->post('pages/delete-batch', 'InventoryTransactionsController::deleteBatch');
    $routes->post('pages/validateField/(:any)', 'InventoryTransactionsController::validateField/$1');
});


