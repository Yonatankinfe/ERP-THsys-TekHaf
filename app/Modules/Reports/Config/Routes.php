<?php
/**
 * @var CodeIgniter\Router\RouteCollection $routes
 */
$routes->group(ADMIN_AREA, ['namespace' => 'App\Modules\Reports\Controllers'], static function ($routes) {
    //  Manage Reports
    $routes->match(['GET', 'POST'],'reports', 'ReportsController::list', ['as' => 'reports-list']); 
    $routes->get('reports/snapshot', 'ReportsController::snapshot', ['as' => 'reports-snapshot-list']);

    $routes->get('reports/proformasnapshot', 'ReportsController::proformaReport');
    $routes->get('reports/salessnapshot', 'ReportsController::salesSnapshot');
    $routes->get('reports/leadssnapshot', 'ReportsController::leadsSnapshot');
    $routes->get('reports/debug-totals', 'ReportsController::debugTotals');
    
   
});


