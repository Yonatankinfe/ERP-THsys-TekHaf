<?php
/**
 * @var CodeIgniter\Router\RouteCollection $routes
 */
$routes->group(ADMIN_AREA, ['namespace' => 'App\Modules\Maintenance\Controllers'], static function ($routes) {
    //  Manage Vehicles
    $routes->match(['GET', 'POST'],'maintenance/requests', 'MaintenanceRequestController::list', ['as' => 'maintenancerequest-list']);

    $routes->get('maintenance/requests/show/(:any)', 'MaintenanceRequestController::show/$1', ['as' => 'maintenancerequest-show']);
    $routes->get('maintenance/requests/new', 'MaintenanceRequestController::create', ['as' => 'maintenancerequest-new']);
    $routes->post('maintenance/requests/save', 'MaintenanceRequestController::save');
    $routes->get('maintenance/requests/edit/(:any)', 'MaintenanceRequestController::edit/$1', ['as' => 'maintenancerequest-edit']);
    $routes->get('maintenance/requests/(:num)/delete', 'MaintenanceRequestController::delete/$1', ['as' => 'maintenancerequest-delete']);
    $routes->post('maintenance/requests/delete-batch', 'MaintenanceRequestController::deleteBatch');
    $routes->post('maintenance/requests/validateField/(:any)', 'MaintenanceRequestController::validateField/$1');
    $routes->get('maintenance/requests/showStartMaintenanceRequestModal/(:any)', 'MaintenanceRequestController::showStartMaintenanceRequestModal/$1', ['as' => 'maintenancerequest-start-request-form']);
    $routes->post('maintenance/requests/startMaintenanceRequest', 'MaintenanceRequestController::startMaintenanceRequest');

    $routes->post('maintenance/requests/completed/(:any)', 'MaintenanceRequestController::completeMaintenanceRequest/$1', ['as' => 'maintenancerequest-complete']);

    $routes->post('maintenance/requests/reject/(:any)', 'MaintenanceRequestController::rejectMaintenanceRequest/$1', ['as' => 'maintenancerequest-reject']);
    $routes->post('maintenance/requests/start-rework/(:any)', 'MaintenanceRequestController::startRework/$1');  
    
    $routes->get('maintenance/requests/activity/new/(:any)', 'MaintenanceRequestController::activityCreate/$1', ['as' => 'maintenance-activity-new']);
    $routes->get('maintenance/requests/activity/edit/(:any)', 'MaintenanceRequestController::activityEdit/$1', ['as' => 'maintenance-activity-edit']);

    $routes->post('maintenance/requests/saveActivity', 'MaintenanceRequestController::saveActivity');
    $routes->post('maintenance/requests/activity/delete/(:num)', 'MaintenanceRequestController::activityDelete/$1', ['as' => 'maintenance-activity-delete']);
    
});
