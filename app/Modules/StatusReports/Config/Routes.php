<?php
/**
 * @var CodeIgniter\Router\RouteCollection $routes
 */
$routes->group(ADMIN_AREA, ['namespace' => 'App\Modules\StatusReports\Controllers'], static function ($routes) {
    //  Manage Reports
    
    // Dashboard view for reports
    $routes->match(['get', 'post'],'status-reports', 'StatusReportsController::list', ['as' => 'statusreports-list']); 

   
});


