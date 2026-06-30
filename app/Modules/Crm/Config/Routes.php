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
        $routes->get('show/(:any)', 'AftersalesController::show/$1', ['as' => 'aftersales-show']);
        $routes->get('edit/(:any)', 'AftersalesController::edit/$1', ['as' => 'aftersales-edit']);
        $routes->get('clientAutocomplete', 'AftersalesController::clientAutocomplete');
        $routes->get('staffAutocomplete', 'AftersalesController::staffAutocomplete');
        $routes->post('save', 'AftersalesController::save');
        $routes->get('invoiceAutocomplete', 'AfterSalesController::invoiceAutocomplete');
$routes->get('getInvoiceDetails/(:num)', 'AfterSalesController::getInvoiceDetails/$1'); 
        $routes->get('crm/aftersales/(:num)/delete', 'AftersalesController::delete/$1', ['as' => 'aftersales-delete']);
        
    });


    
});
