<?php
/**
 * @var CodeIgniter\Router\RouteCollection $routes
 */
$routes->group(ADMIN_AREA, ['namespace' => 'App\Modules\MaintenanceReports\Controllers'], static function ($routes) { 

    $routes->match(['GET', 'POST'],'reports/maintenance', 'MaintenanceReportsController::list', ['as' => 'maintenancereport-list']);  

  // --- Routes for Spare Parts Usage Report ---
    $routes->get('reports/maintenance/parts-usage-by-vehicle', 'MaintenanceReportsController::partsUsageByVehicleList', ['as' => 'parts-usage-by-vehicle-list']);
    $routes->get('reports/maintenance/get-parts-usage-data', 'MaintenanceReportsController::getPartsUsageByVehicleData');

});