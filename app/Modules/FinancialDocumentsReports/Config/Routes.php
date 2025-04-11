<?php
/**
 * @var CodeIgniter\Router\RouteCollection $routes
 */
$routes->group(ADMIN_AREA, ['namespace' => 'App\Modules\FinancialDocumentsReports\Controllers'], static function ($routes) {
    
    //  Manage Sales reports
    
    $routes->match(['GET', 'POST'],'reports/sales', 'SalesReportsController::list', ['as' => 'sales-reports-list']);
   // $routes->match(['GET', 'POST'],'sales-reports', 'SalesReportsController::list', ['as' => 'salesreports-list']);
    
    //  Manage Quotes reports
    $routes->match(['GET', 'POST'],'proforma-reports', 'QuoteReportsController::list', ['as' => 'quotereports-list']);
    $routes->match(['GET', 'POST'],'reports/proformas', 'QuoteReportsController::list', ['as' => 'quote-reports-list']);
    

});
