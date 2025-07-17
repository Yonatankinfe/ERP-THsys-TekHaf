<?php
/**
 * @var CodeIgniter\Router\RouteCollection $routes
 */
$routes->group(ADMIN_AREA, ['namespace' => 'App\Modules\MaintenanceReports\Controllers'], static function ($routes) { 

    $routes->match(['GET', 'POST'],'reports/maintenance', 'MaintenanceReportsController::list', ['as' => 'maintenancereport-list']);  

});