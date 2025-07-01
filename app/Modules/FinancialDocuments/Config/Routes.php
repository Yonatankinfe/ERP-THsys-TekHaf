<?php
/**
 * @var CodeIgniter\Router\RouteCollection $routes
 */
$routes->group(ADMIN_AREA, ['namespace' => 'App\Modules\FinancialDocuments\Controllers'], static function ($routes) {
    
    //  Manage Sales invoices
    $routes->match(['GET', 'POST'],'sales-invoices', 'SalesInvoicesController::list', ['as' => 'salesinvoices-list']);
    $routes->get('sales-invoices/new', 'SalesInvoicesController::create', ['as' => 'salesinvoice-new']);
    $routes->post('sales-invoices/save', 'SalesInvoicesController::save');
    $routes->get('sales-invoices/show/(:any)', 'SalesInvoicesController::show/$1', ['as' => 'salesinvoice-show']);
    $routes->get('sales-invoices/edit/(:any)', 'SalesInvoicesController::edit/$1', ['as' => 'salesinvoice-edit']);
    $routes->get('sales-invoices/(:num)/delete', 'SalesInvoicesController::delete/$1', ['as' => 'salesinvoice-delete']);
    $routes->post('sales-invoices/validateField/(:any)', 'SalesInvoicesController::validateField/$1');
    $routes->get('sales-invoices/clientAutocomplete', 'SalesInvoicesController::clientAutocomplete');
    $routes->get('sales-invoices/itemAutocomplete', 'SalesInvoicesController::itemAutocomplete');
    $routes->get('sales-invoices/itemAutocompleteTwo', 'SalesInvoicesController::itemAutocompleteTwo');
    $routes->get('sales-invoices/print/(:any)', 'SalesInvoicesController::print/$1', ['as' => 'salesinvoice-print']);
    $routes->post('sales-invoices/validateField/(:any)', 'SalesInvoicesController::validateField/$1');

    //  Manage Quotes (Proformas)
    $routes->match(['GET', 'POST'],'proformas', 'QuoteController::list', ['as' => 'quote-list']);
    $routes->get('proformas/new', 'QuoteController::create', ['as' => 'quote-new']);
    $routes->post('proformas/save', 'QuoteController::save');
    $routes->get('proformas/show/(:any)', 'QuoteController::show/$1', ['as' => 'quote-show']);
    $routes->get('proformas/edit/(:any)', 'QuoteController::edit/$1', ['as' => 'quote-edit']);
    $routes->get('proformas/(:num)/delete', 'QuoteController::delete/$1', ['as' => 'quote-delete']);
    $routes->post('proformas/validateField/(:any)', 'QuoteController::validateField/$1');
    $routes->get('proformas/clientAutocomplete', 'QuoteController::clientAutocomplete');
    $routes->get('proformas/itemAutocomplete', 'QuoteController::itemAutocomplete');
    $routes->get('proformas/itemAutocompleteTwo', 'QuoteController::itemAutocompleteTwo');
    $routes->get('proformas/print/(:any)', 'QuoteController::print/$1', ['as' => 'quote-print']);
    $routes->get('proformas/duplicate/(:num)', 'QuoteController::duplicate/$1', ['as' => 'quote-duplicate']);

    // Approval request (Change from draft pendding)
    $routes->get('proformas/showApprovalRequestModal/(:any)', 'QuoteController::showApprovalRequestModal/$1', ['as' => 'quote-show-approval-request-modal']);
    $routes->get('proformas/showReturnToDraftRequestModal/(:any)', 'QuoteController::showReturnToDraftRequestModal/$1', ['as' => 'quote-show-return-to-draft-modal']);

    // Quote return to draft
    $routes->post('proformas/returnToDraftRequestQuote', 'QuoteController::returnToDraftRequestQuote');
    
    // Quote approval request
    $routes->post('proformas/approvalRequestQuote', 'QuoteController::approvalRequestQuote');

    // Approval form (Change from pending to approved)
    $routes->get('proformas/showApprovalModal/(:any)', 'QuoteController::showApprovalModal/$1', ['as' => 'quote-show-modal']);
    $routes->post('proformas/approveQuote', 'QuoteController::approveQuote');


});