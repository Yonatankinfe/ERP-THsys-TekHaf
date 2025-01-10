<?php
/**
 * @var CodeIgniter\Router\RouteCollection $routes
 */
$routes->group(ADMIN_AREA, ['namespace' => 'App\Modules\StatusTracker\Controllers'], static function ($routes) {
    //  Manage StatusTracker
    $routes->match(['GET', 'POST'],'settings/status-tracker', 'StatusTrackerController::list', ['as' => 'status-tracker-list']);
    $routes->get('settings/status-tracker/new', 'StatusTrackerController::create', ['as' => 'status-tracker-new']);
    $routes->post('settings/status-tracker/save', 'StatusTrackerController::save');
    $routes->get('settings/status-tracker/(:num)', 'StatusTrackerController::edit/$1', ['as' => 'status-tracker-edit']);
    $routes->get('settings/status-tracker/(:num)/delete', 'StatusTrackerController::delete/$1', ['as' => 'status-tracker-delete']);
    $routes->post('settings/status-tracker/delete-batch', 'StatusTrackerController::deleteBatch');
    $routes->post('settings/status-tracker/validateField/(:any)', 'StatusTrackerController::validateField/$1');
});
