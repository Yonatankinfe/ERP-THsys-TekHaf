<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->group(ADMIN_AREA, ['namespace' => 'App\Modules\crm\Controllers'], static function ($routes) {

    //  Manage Employees 
    $routes->group('crm/aftersales', static function ($routes) {

        $routes->match(['GET', 'POST'], '/', 'AftersalesController::list', ['as' => 'aftersales-list']);
        $routes->get('new', 'AftersalesController::create', ['as' => 'newcase-new']);
        $routes->get('request', 'AftersalesController::request', ['as' => 'newcase-request']);
        $routes->get('view/(:any)', 'AftersalesController::view/$1', ['as' => 'aftersales-show']);// short time 
        $routes->get('edit/(:any)', 'AftersalesController::edit/$1', ['as' => 'aftersales-edit']);
        $routes->get('clientAutocomplete', 'AftersalesController::clientAutocomplete');
        $routes->get('staffAutocomplete', 'AftersalesController::staffAutocomplete');
        $routes->post('save', 'AftersalesController::save');
        $routes->get('invoiceAutocomplete', 'AfterSalesController::invoiceAutocomplete');
        $routes->get('getInvoiceDetails/(:num)', 'AfterSalesController::getInvoiceDetails/$1');
        $routes->get('crm/aftersales/(:num)/delete', 'AftersalesController::delete/$1', ['as' => 'aftersales-delete']);

        // Export — GET so CSV/Excel can be plain downloads; "copy" hits export/data for JSON
        $routes->get('export/data', 'AftersalesController::exportData', ['as' => 'aftersales-export-data']);
        $routes->get('export/csv', 'AftersalesController::exportCsv', ['as' => 'aftersales-export-csv']);
        $routes->get('export/excel', 'AftersalesController::exportExcel', ['as' => 'aftersales-export-excel']);
        
    });


    
});
