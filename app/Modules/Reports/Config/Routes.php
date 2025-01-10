<?php
/**
 * @var CodeIgniter\Router\RouteCollection $routes
 */
$routes->group(ADMIN_AREA, ['namespace' => 'App\Modules\Reports\Controllers'], static function ($routes) {
    //  Manage Reports
    $routes->match(['GET', 'POST'],'reports', 'ReportsController::list', ['as' => 'reports-list']); 
    $routes->match(['GET', 'POST'],'reports-snapshot', 'ReportsController::snapshot', ['as' => 'reports-snapshot']); 
    $routes->get('reports/proforma', 'ReportsController::proformaReport');
    $routes->get('reports/sales', 'ReportsController::salesSnapshot');
    
   
});


