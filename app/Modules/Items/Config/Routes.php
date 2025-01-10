<?php
/**
 * @var CodeIgniter\Router\RouteCollection $routes
 */
$routes->group(ADMIN_AREA, ['namespace' => 'App\Modules\Items\Controllers'], static function ($routes) {
    //  Manage Items
    $routes->match(['GET', 'POST'],'items', 'ItemController::list', ['as' => 'items-list']);
    $routes->get('items/new', 'ItemController::create', ['as' => 'item-new']);
    $routes->post('items/save', 'ItemController::save');
    $routes->get('items/(:num)', 'ItemController::edit/$1', ['as' => 'item-edit']);
    $routes->get('items/(:num)/delete', 'ItemController::delete/$1', ['as' => 'item-delete']);
    $routes->post('items/delete-batch', 'ItemController::deleteBatch');
    $routes->post('items/validateField/(:any)', 'ItemController::validateField/$1');
    $routes->post('items/saveAjax', 'ItemController::saveAjax');
});
