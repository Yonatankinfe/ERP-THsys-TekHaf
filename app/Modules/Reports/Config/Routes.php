<?php
/**
 * @var CodeIgniter\Router\RouteCollection $routes
 */
$routes->group(ADMIN_AREA, ['namespace' => 'App\Modules\Reports\Controllers'], static function ($routes) {
    //  Manage Reports
    $routes->match(['get', 'post'],'reports', 'ReportsController::list', ['as' => 'reports-list']); // Dashboard view for reports
    
   
});


