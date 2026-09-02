<?php
/**
 * @var CodeIgniter\Router\RouteCollection $routes
 */
$routes->group(
    ADMIN_AREA,
    ['namespace' => 'App\Modules\FinancialDocuments\Controllers'],
    static function ($routes) {
        //  Manage Quotes (Proformas)

        $routes->group('proformas', static function ($routes) {
            $routes->match(['GET', 'POST'], '/', 'QuoteController::list', [
                'as' => 'quote-list',
            ]);
            $routes->get('get-table-data', 'QuoteController::getTableData');

            $routes->get('new', 'QuoteController::create', [
                'as' => 'quote-new',
            ]);
            $routes->post('save', 'QuoteController::save');
            $routes->get('show/(:any)', 'QuoteController::show/$1', [
                'as' => 'quote-show',
            ]);
            $routes->get('edit/(:any)', 'QuoteController::edit/$1', [
                'as' => 'quote-edit',
            ]);
            $routes->get('delete/(:num)', 'QuoteController::delete/$1', [
                'as' => 'quote-delete',
            ]);
            $routes->post(
                'validateField/(:any)',
                'QuoteController::validateField/$1',
            );
            $routes->get(
                'clientAutocomplete',
                'QuoteController::clientAutocomplete',
            );
            $routes->get(
                'itemAutocomplete',
                'QuoteController::itemAutocomplete',
            );
            $routes->get(
                'itemAutocompleteTwo',
                'QuoteController::itemAutocompleteTwo',
            );
            $routes->get('print/(:any)', 'QuoteController::print/$1', [
                'as' => 'quote-print',
            ]);
            $routes->get('duplicate/(:num)', 'QuoteController::duplicate/$1', [
                'as' => 'quote-duplicate',
            ]);

            // Approval request (Change from draft pendding)
            $routes->get(
                'showApprovalRequestModal/(:any)',
                'QuoteController::showApprovalRequestModal/$1',
                ['as' => 'quote-show-approval-request-modal'],
            );
            $routes->get(
                'showReturnToDraftRequestModal/(:any)',
                'QuoteController::showReturnToDraftModal/$1',
                ['as' => 'quote-show-return-to-draft-modal'],
            );

            // Quote return to draft
            $routes->post(
                'returnToDraftRequestQuote',
                'QuoteController::returnToDraft',
            );

            // Quote approval request
            $routes->post(
                'approvalRequestQuote',
                'QuoteController::requestApproval',
            );

            // Approval form (Change from pending to approved)
            $routes->get(
                'showApprovalModal/(:any)',
                'QuoteController::showApprovalModal/$1',
                ['as' => 'quote-show-modal'],
            );
            $routes->post('approveQuote', 'QuoteController::approve');
        });

        //  Manage Sales invoices
        $routes->group('sales-invoices', static function ($routes) {
            $routes->match(
                ['GET', 'POST'],
                '/',
                'SalesInvoicesController::list',
                ['as' => 'salesinvoices-list'],
            );
            $routes->get('new', 'SalesInvoicesController::create', [
                'as' => 'salesinvoice-new',
            ]);
            $routes->post('save', 'SalesInvoicesController::save');
            $routes->get('show/(:any)', 'SalesInvoicesController::show/$1', [
                'as' => 'salesinvoice-show',
            ]);
            $routes->get('edit/(:any)', 'SalesInvoicesController::edit/$1', [
                'as' => 'salesinvoice-edit',
            ]);
            $routes->get(
                'delete/(:num)',
                'SalesInvoicesController::delete/$1',
                ['as' => 'salesinvoice-delete'],
            );
            $routes->post(
                'validateField/(:any)',
                'SalesInvoicesController::validateField/$1',
            );
            $routes->get(
                'clientAutocomplete',
                'SalesInvoicesController::clientAutocomplete',
            );
            $routes->get(
                'itemAutocomplete',
                'SalesInvoicesController::itemAutocomplete',
            );
            $routes->get(
                'itemAutocompleteTwo',
                'SalesInvoicesController::itemAutocompleteTwo',
            );
            $routes->get('print/(:any)', 'SalesInvoicesController::print/$1', [
                'as' => 'salesinvoice-print',
            ]);
            $routes->post(
                'validateField/(:any)',
                'SalesInvoicesController::validateField/$1',
            );
        });
    },
);
