<?php
/**
 * @var CodeIgniter\Router\RouteCollection $routes
 */
$routes->group(ADMIN_AREA, ['namespace' => 'App\Modules\VehiclesIdentification\Controllers'], static function ($routes) {
    //  Manage Vehicles
    $routes->match(['GET', 'POST'],'tractors', 'VehiclesIdentificationController::list', ['as' => 'vehicleidentification-list']);

    $routes->get('tractors/show/(:any)', 'VehiclesIdentificationController::show/$1', ['as' => 'vehicleidentification-show']);
    $routes->get('tractors/new', 'VehiclesIdentificationController::create', ['as' => 'vehicleidentification-new']);
    $routes->post('tractors/save', 'VehiclesIdentificationController::save');

    $routes->get('tractors/edit/(:any)', 'VehiclesIdentificationController::edit/$1', ['as' => 'vehicleidentification-edit']);
    $routes->get('tractors/(:num)/delete', 'VehiclesIdentificationController::delete/$1', ['as' => 'vehicleidentification-delete']);
    $routes->post('tractors/delete-batch', 'VehiclesIdentificationController::deleteBatch');
    $routes->post('tractors/validateField/(:any)', 'VehiclesIdentificationController::validateField/$1');
    
});
