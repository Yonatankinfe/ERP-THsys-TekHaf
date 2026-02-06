<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->group(ADMIN_AREA, ['namespace' => 'App\\Modules\\Loans\\Controllers'], static function ($routes) {
    $routes->group('loans', static function ($routes) {
        $routes->get('/', 'LoansController::index', ['as' => 'loans-list']);
        $routes->get('create', 'LoansController::create', ['as' => 'loans-create']);
        $routes->post('save', 'LoansController::save', ['as' => 'loans-save']);
        $routes->get('show/(:segment)', 'LoansController::show/$1', ['as' => 'loans-show']);
        $routes->get('edit/(:segment)', 'LoansController::edit/$1', ['as' => 'loans-edit']);
        $routes->get('transactions/(:segment)', 'LoansController::transactions/$1', ['as' => 'loans-transactions']);
        $routes->get('request-confirm/(:num)', 'LoansController::requestConfirm/$1', ['as' => 'loans-request-confirm']);
        $routes->get('request-loan/(:num)', 'LoansController::requestLoan/$1', ['as' => 'loans-request']);
        $routes->get('review/(:num)', 'LoansController::review/$1', ['as' => 'loans-review']);
        $routes->post('process-review', 'LoansController::processReview', ['as' => 'loans-process-review']);
        $routes->get('approve/(:num)/(:segment)', 'LoansController::approve/$1/$2', ['as' => 'loans-approve']);
        $routes->get('approve-next/(:num)', 'LoansController::approveNext/$1', ['as' => 'loans-approve-next']);
        $routes->post('process-approval', 'LoansController::processApproval', ['as' => 'loans-process-approval']);
        $routes->get('delete/(:segment)', 'LoansController::delete/$1', ['as' => 'loans-delete']);

        $routes->group('policies', static function ($routes) {
            $routes->get('/', 'LoanPoliciesController::index', ['as' => 'loan-policies-list']);
            $routes->get('create', 'LoanPoliciesController::create', ['as' => 'loan-policies-create']);
            $routes->post('save', 'LoanPoliciesController::save', ['as' => 'loan-policies-save']);
            $routes->get('edit/(:num)', 'LoanPoliciesController::edit/$1', ['as' => 'loan-policies-edit']);
            $routes->get('delete/(:num)', 'LoanPoliciesController::delete/$1', ['as' => 'loan-policies-delete']);
        });
    });
});
