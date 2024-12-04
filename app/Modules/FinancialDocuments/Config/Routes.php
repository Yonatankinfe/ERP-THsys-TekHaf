<?php
/**
 * @var CodeIgniter\Router\RouteCollection $routes
 */
$routes->group(ADMIN_AREA, ['namespace' => 'App\Modules\FinancialDocuments\Controllers'], static function ($routes) {
    //  Manage Invoices
    $routes->match(['get', 'post'],'invoices', 'InvoiceController::list', ['as' => 'invoice-list']);
    $routes->get('invoices/new', 'InvoiceController::create', ['as' => 'invoice-new']);
    $routes->post('invoices/save', 'InvoiceController::save');
    $routes->get('invoices/show/(:any)', 'InvoiceController::show/$1', ['as' => 'invoice-show']);
    $routes->get('invoices/edit/(:any)', 'InvoiceController::edit/$1', ['as' => 'invoice-edit']);
    $routes->get('invoices/(:num)/delete', 'InvoiceController::delete/$1', ['as' => 'invoice-delete']);
    $routes->post('invoices/validateField/(:any)', 'InvoiceController::validateField/$1');

    //  Manage Quotes
    $routes->match(['get', 'post'],'proformas', 'QuoteController::list', ['as' => 'quote-list']);
    $routes->get('proformas/new', 'QuoteController::create', ['as' => 'quote-new']);
    $routes->post('proformas/save', 'QuoteController::save');
    $routes->get('proformas/show/(:any)', 'QuoteController::show/$1', ['as' => 'quote-show']);
    $routes->get('proformas/edit/(:any)', 'QuoteController::edit/$1', ['as' => 'quote-edit']);
    $routes->get('proformas/(:num)/delete', 'QuoteController::delete/$1', ['as' => 'quote-delete']);
    $routes->post('proformas/validateField/(:any)', 'QuoteController::validateField/$1');
    $routes->get('proformas/clientAutocomplete', 'QuoteController::clientAutocomplete');
    $routes->get('proformas/itemAutocomplete', 'QuoteController::itemAutocomplete');
    $routes->get('proformas/itemAutocompleteTwo', 'QuoteController::itemAutocompleteTwo');

    // Approval request (Change from draft pendding)
     $routes->get('proformas/showApprovalRequestModal/(:any)', 'QuoteController::showApprovalRequestModal/$1', ['as' => 'quote-show-approval-request-modal']);
    $routes->post('proformas/approvalRequestQuote', 'QuoteController::approvalRequestQuote');

    // Approval form (Change from pending to approved)
     $routes->get('proformas/showApprovalModal/(:any)', 'QuoteController::showApprovalModal/$1', ['as' => 'quote-show-modal']);
    $routes->post('proformas/approveQuote', 'QuoteController::approveQuote');



});
