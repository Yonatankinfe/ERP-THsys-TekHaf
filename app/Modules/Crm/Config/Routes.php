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
        
        // AJAX endpoints for activity feed and inline updates
        $routes->post('update/(:any)', 'AftersalesController::update/$1');
        $routes->post('changeStatus/(:any)', 'AftersalesController::changeStatus/$1');
        $routes->post('changePriority/(:any)', 'AftersalesController::changePriority/$1');
        $routes->post('assign/(:any)', 'AftersalesController::assign/$1');
        $routes->post('addNote/(:any)', 'AftersalesController::addNote/$1');
        $routes->get('getActivities/(:any)', 'AftersalesController::getActivities/$1');

        //follwup
        $routes->get('followup/add/(:any)',   'AftersalesController::addFollowup/$1',   ['as' => 'aftersales-followup-add']);
        $routes->post('followup/store/(:any)','AftersalesController::storeFollowup/$1');
        $routes->get('followup/show/(:any)',  'AftersalesController::showFollowup/$1',  ['as' => 'aftersales-followup-show']);
        $routes->get('followup/edit/(:any)',  'AftersalesController::editFollowup/$1',  ['as' => 'aftersales-followup-edit']);
        $routes->post('followup/update/(:any)','AftersalesController::updateFollowup/$1');
        $routes->post('followup/delete/(:any)','AftersalesController::deleteFollowup/$1');
        $routes->get('followup/list/(:any)',  'AftersalesController::followupList/$1',  ['as' => 'aftersales-followup-list']);
        $routes->get('followup/confirm-delete/(:any)', 'AftersalesController::confirmDeleteFollowup/$1');

        // Delete (fixed path)
        $routes->get('delete/(:num)', 'AftersalesController::delete/$1', ['as' => 'aftersales-delete']);

        // Export — GET so CSV/Excel can be plain downloads; "copy" hits export/data for JSON
        $routes->get('export/data', 'AftersalesController::exportData', ['as' => 'aftersales-export-data']);
        $routes->get('export/csv', 'AftersalesController::exportCsv', ['as' => 'aftersales-export-csv']);
        $routes->get('export/excel', 'AftersalesController::exportExcel', ['as' => 'aftersales-export-excel']);
        
    });
});