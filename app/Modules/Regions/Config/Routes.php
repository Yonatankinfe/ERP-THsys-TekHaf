<?php
/**
 * @var CodeIgniter\Router\RouteCollection $routes
 */
$routes->group(ADMIN_AREA, ['namespace' => 'App\Modules\Regions\Controllers'], static function ($routes) {
    //  Manage Regions
    $routes->match(['get', 'post'],'settings/regions', 'RegionsController::list', ['as' => 'regions-list']);
    $routes->get('settings/regions/new', 'RegionsController::create', ['as' => 'region-new']);
    $routes->post('settings/regions/save', 'RegionsController::save');
    $routes->get('settings/regions/(:num)', 'RegionsController::edit/$1', ['as' => 'region-edit']);
    $routes->get('settings/regions/(:num)/delete', 'RegionsController::delete/$1', ['as' => 'region-delete']);
    $routes->post('settings/regions/delete-batch', 'RegionsController::deleteBatch');
    $routes->post('settings/regions/validateField/(:any)', 'RegionsController::validateField/$1');
});
