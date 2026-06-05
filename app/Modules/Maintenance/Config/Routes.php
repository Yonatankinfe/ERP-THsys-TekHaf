<?php
/**
 * @var CodeIgniter\Router\RouteCollection $routes
*/
// Cron Job - Protect from web access
// Allow both CLI and HTTP (but controller will restrict access)
// CLI route for cron jobs
$routes->cli('cron/check-overdue-requests', '\App\Modules\Maintenance\Controllers\CronController::checkOverdueRequests');

// HTTP route for manual testing (optional - remove in production)
if (ENVIRONMENT === 'development') {
    $routes->get('cron/check-overdue-requests', '\App\Modules\Maintenance\Controllers\CronController::checkOverdueRequests');
}

// Database backup cron job (CLI only)
$routes->cli('backup/database', '\App\Modules\Maintenance\Controllers\DatabaseBackupController::backupDatabase');

$routes->group(ADMIN_AREA, ['namespace' => 'App\Modules\Maintenance\Controllers'], static function ($routes) {
    
    // --- Vehicle Maintenance Master Routes ---
    $routes->group('maintenance/requests', static function ($routes) {

    $routes->match(['GET', 'POST'],'/', 'MaintenanceRequestController::list', ['as' => 'maintenancerequest-list']);
    $routes->get('show/(:any)', 'MaintenanceRequestController::show/$1', ['as' => 'maintenancerequest-show']);
    $routes->get('new', 'MaintenanceRequestController::create', ['as' => 'maintenancerequest-new']);
    $routes->post('save', 'MaintenanceRequestController::save');
    $routes->get('edit/(:any)', 'MaintenanceRequestController::edit/$1', ['as' => 'maintenancerequest-edit']);
    $routes->get('delete/(:num)', 'MaintenanceRequestController::delete/$1', ['as' => 'maintenancerequest-delete']);
    $routes->post('delete-batch', 'MaintenanceRequestController::deleteBatch');
    $routes->post('validateField/(:any)', 'MaintenanceRequestController::validateField/$1');
    $routes->get('showStartMaintenanceRequestModal/(:any)', 'MaintenanceRequestController::showStartMaintenanceRequestModal/$1', ['as' => 'maintenancerequest-start-request-form']);
    $routes->post('startMaintenanceRequest', 'MaintenanceRequestController::startMaintenanceRequest');
    $routes->post('completed/(:any)', 'MaintenanceRequestController::completeMaintenanceRequest/$1', ['as' => 'maintenancerequest-complete']);
    $routes->post('reject/(:any)', 'MaintenanceRequestController::rejectMaintenanceRequest/$1', ['as' => 'maintenancerequest-reject']);
    $routes->post('start-rework/(:any)', 'MaintenanceRequestController::startRework/$1');  
    $routes->get('activity/new/(:any)', 'MaintenanceRequestController::activityCreate/$1', ['as' => 'maintenance-activity-new']);
    $routes->get('activity/edit/(:any)', 'MaintenanceRequestController::activityEdit/$1', ['as' => 'maintenance-activity-edit']);
    $routes->post('saveActivity', 'MaintenanceRequestController::saveActivity');
    $routes->post('activity/delete/(:num)', 'MaintenanceRequestController::activityDelete/$1', ['as' => 'maintenance-activity-delete']);

    // Transport Acknowledge Receipt Route
    $routes->post('receive/(:any)', 'MaintenanceRequestController::receiveVehicle/$1', ['as' => 'maintenancerequest-receive']);    
    
    });        

});