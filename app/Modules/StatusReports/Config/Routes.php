<?php
/**
 * @var CodeIgniter\Router\RouteCollection $routes
 */
$routes->group(ADMIN_AREA, ['namespace' => 'App\Modules\StatusReports\Controllers'], static function ($routes) {
    //  Manage Reports
    
    // Dashboard view for reports
    $routes->match(['GET', 'POST'],'status-reports', 'StatusReportsController::list', ['as' => 'statusreports-list']); 
    $routes->get('reports/status', 'StatusReportsController::list', ['as' => 'status-reports-list']);

   
});


