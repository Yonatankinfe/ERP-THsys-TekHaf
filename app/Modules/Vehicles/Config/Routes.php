<?php
/**
 * @var CodeIgniter\Router\RouteCollection $routes
 */
$routes->group(ADMIN_AREA, ['namespace' => 'App\Modules\Vehicles\Controllers'], static function ($routes) {
    //  Manage Vehicles
    $routes->match(['GET', 'POST'],'vehicles', 'VehiclesController::list', ['as' => 'vehicles-list']);
    $routes->get('vehicles/new', 'VehiclesController::create', ['as' => 'vehicle-new']);
    $routes->post('vehicles/save', 'VehiclesController::save');
    $routes->get('vehicles/show/(:any)', 'VehiclesController::show/$1', ['as' => 'vehicle-show']);
    $routes->get('vehicles/(:num)', 'VehiclesController::edit/$1', ['as' => 'vehicle-edit']);
    $routes->get('vehicles/(:num)/delete', 'VehiclesController::delete/$1', ['as' => 'vehicle-delete']);
    $routes->post('vehicles/delete-batch', 'VehiclesController::deleteBatch');
    $routes->post('vehicles/validateField/(:any)', 'VehiclesController::validateField/$1');
});
