<?php
/**
 * @var CodeIgniter\Router\RouteCollection $routes
 */
$routes->group(ADMIN_AREA, ['namespace' => 'App\Modules\Items\Controllers'], static function ($routes) {
    //  Manage Items
    $routes->match(['get', 'post'],'settings/items', 'ItemController::list', ['as' => 'items-list']);
    $routes->get('settings/items/new', 'ItemController::create', ['as' => 'item-new']);
    $routes->post('settings/items/save', 'ItemController::save');
    $routes->get('settings/items/(:num)', 'ItemController::edit/$1', ['as' => 'item-edit']);
    $routes->get('settings/items/(:num)/delete', 'ItemController::delete/$1', ['as' => 'item-delete']);
    $routes->post('settings/items/delete-batch', 'ItemController::deleteBatch');
    $routes->post('settings/items/validateField/(:any)', 'ItemController::validateField/$1');
    $routes->post('settings/items/saveAjax', 'ItemController::saveAjax');
});
