<?php
/**
 * @var CodeIgniter\Router\RouteCollection $routes
 */
$routes->group(ADMIN_AREA, ['namespace' => 'App\Modules\Reports\Controllers'], static function ($routes) {
    //  Manage Reports
    $routes->match(['GET', 'POST'],'reports', 'ReportsController::list', ['as' => 'reports-list']); 
    $routes->get('reports/snapshot', 'ReportsController::snapshot', ['as' => 'reports-snapshot-list']);
    $routes->get('reports/employees', 'ReportsController::employeeReport', ['as' => 'reports-employee-report']);

    $routes->get('reports/proformasnapshot', 'ReportsController::proformaReport');
    $routes->get('reports/salessnapshot', 'ReportsController::salesSnapshot');
    $routes->get('reports/leadssnapshot', 'ReportsController::leadsSnapshot');
    $routes->get('reports/headline', 'ReportsController::headlineStrip');
    $routes->get('reports/trend12', 'ReportsController::trend12');
    $routes->get('reports/attention-health', 'ReportsController::attentionHealth');
    $routes->get('reports/sales-mix', 'ReportsController::salesMix');
    $routes->get('reports/top-performers', 'ReportsController::topPerformers');
    $routes->get('reports/compact-leads', 'ReportsController::compactLeads');
    $routes->get('reports/leads', 'ReportsController::leadsPage', ['as' => 'reports-leads']);
    $routes->get('reports/export/snapshot', 'ReportsController::exportSnapshot', ['as' => 'reports-export-snapshot']);
    $routes->get('reports/export/widget/(:segment)', 'ReportsController::exportWidget/$1', ['as' => 'reports-export-widget']);
    $routes->get('reports/debug-totals', 'ReportsController::debugTotals');
    
   
});


