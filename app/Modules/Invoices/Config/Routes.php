<?php
/**
 * @var CodeIgniter\Router\RouteCollection $routes
 */
$routes->group(ADMIN_AREA, ['namespace' => 'App\Modules\Invoices\Controllers'], static function ($routes) {
    //  Manage Items
    $routes->match(['get', 'post'],'invoices', 'InvoiceController::list', ['as' => 'invoice-list']);
    $routes->get('invoices/new', 'InvoiceController::create', ['as' => 'invoice-new']);
    $routes->post('invoices/save', 'InvoiceController::save');
    $routes->get('invoices/show/(:any)', 'InvoiceController::show/$1', ['as' => 'invoice-show']);
    $routes->get('invoices/edit/(:any)', 'InvoiceController::edit/$1', ['as' => 'invoice-edit']);
    $routes->get('invoices/(:num)/delete', 'InvoiceController::delete/$1', ['as' => 'invoice-delete']);
    $routes->post('invoices/delete-batch', 'InvoiceController::deleteBatch');
    $routes->post('invoices/validateField/(:any)', 'InvoiceController::validateField/$1');
});
