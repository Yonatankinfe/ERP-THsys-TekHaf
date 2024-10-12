<?php
/**
 * @var CodeIgniter\Router\RouteCollection $routes
 */
$routes->group(ADMIN_AREA, ['namespace' => 'App\Modules\Qpmmetrics\Controllers'], static function ($routes) {
    //  Manage Qpmmetrics
    $routes->match(['get', 'post'],'qpmmetrics', 'QpmmetricsController::list', ['as' => 'qpmmetrics-list']);
    $routes->get('qpmmetrics/new', 'QpmmetricsController::create', ['as' => 'qpmmetric-new']);
    $routes->post('qpmmetrics/save', 'QpmmetricsController::save');
    $routes->get('qpmmetrics/(:num)', 'QpmmetricsController::edit/$1', ['as' => 'qpmmetric-edit']);
    $routes->get('qpmmetrics/show/(:num)', 'QpmmetricsController::show/$1', ['as' => 'qpmmetric-show']);
    $routes->get('qpmmetrics/(:num)/delete', 'QpmmetricsController::delete/$1', ['as' => 'qpmmetric-delete']);

    $routes->get('qpmmetrics/(:num)/measurements', 'QpmmetricsController::measurements/$1', ['as' => 'qpmmetric-measurements']);
    $routes->post('qpmmetrics/(:num)/measurements', 'QpmmetricsController::saveMeasurements/$1');

    $routes->post('qpmmetrics/delete-batch', 'QpmmetricsController::deleteBatch');
    $routes->post('qpmmetrics/validateField/(:any)', 'QpmmetricsController::validateField/$1');

    $routes->post('qpmmetrics/(:num)/measurements/validateField/(:any)', 'QpmmetricsController::validateMeasurementField/$1');

});
