<?php
/**
 * @var CodeIgniter\Router\RouteCollection $routes
 */
$routes->group(ADMIN_AREA, ['namespace' => 'App\Modules\Reports\Controllers'], static function ($routes) {
    //  Manage Reports
    $routes->match(['get', 'post'],'reports', 'ReportsController::list', ['as' => 'reports-list']); 
    $routes->match(['get', 'post'],'reports-snapshot', 'ReportsController::snapshot', ['as' => 'reports-snapshot']); 
//    $routes->match(['get', 'post'],'reports/sales-snapshot', 'ReportsController::salesSnapshot', ['as' => 'sales-snapshot-reports']); 
    $routes->get('reports/proforma', 'ReportsController::proformaReport');
    $routes->get('reports/sales', 'ReportsController::salesSnapshot');
    
   
});


