<?php
/**
 * @var CodeIgniter\Router\RouteCollection $routes
 */
$routes->group(ADMIN_AREA, ['namespace' => 'App\Modules\Vehicles\Controllers'], static function ($routes) {
    //  Manage Vehicles
    $routes->match(['GET', 'POST'],'tractors', 'VehicleController::list', ['as' => 'vehicleidentification-list']);

    $routes->get('tractors/show/(:any)', 'VehicleController::show/$1', ['as' => 'vehicleidentification-show']);
    $routes->get('tractors/new', 'VehicleController::create', ['as' => 'vehicleidentification-new']);
    $routes->post('tractors/save', 'VehicleController::save');

    $routes->get('tractors/edit/(:any)', 'VehicleController::edit/$1', ['as' => 'vehicleidentification-edit']);
    $routes->get('tractors/(:num)/delete', 'VehicleController::delete/$1', ['as' => 'vehicleidentification-delete']);
    $routes->post('tractors/delete-batch', 'VehicleController::deleteBatch');
    $routes->post('tractors/validateField/(:any)', 'VehicleController::validateField/$1');
    
});
