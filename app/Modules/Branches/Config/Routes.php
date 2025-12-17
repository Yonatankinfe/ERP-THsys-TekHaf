<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->group(ADMIN_AREA, ['namespace' => 'App\Modules\Branches\Controllers'], static function ($routes) {
   
    $routes->match(['GET', 'POST'], 'branches', 'BranchesController::list', ['as' => 'branches-list']);
    $routes->get('branches/new', 'BranchesController::create', ['as' => 'branch-new']);
    $routes->get('branches/show/(:any)', 'BranchesController::show/$1', ['as' => 'branch-show']);

    $routes->get('branches/edit/(:any)', 'BranchesController::edit/$1', ['as' => 'branch-edit']);
    
    $routes->post('branches/request-approval/(:any)', 'BranchesController::requestApproval/$1');

    $routes->post('branches/approve/(:any)', 'BranchesController::approve/$1');
    $routes->post('branches/rejected/(:any)', 'BranchesController::rejected/$1');
    $routes->post('branches/backtodraft/(:any)', 'BranchesController::backToDraft/$1');

    //htmx form display form
    $routes->get('branches/approvalform/(:any)', 'BranchesController::approvalForm/$1', ['as' => 'branch-approvalform']);
    $routes->get('branches/backtodraftform/(:any)', 'BranchesController::backToDraftForm/$1', ['as' => 'branch-backtodraftform']);
    $routes->get('branches/rejectedform/(:any)?', 'BranchesController::rejectedForm/$1', ['as' => 'branch-rejectedform']);

    $routes->post('branches/save', 'BranchesController::save');
    $routes->get('branches/(:num)/delete', 'BranchesController::delete/$1', ['as' => 'branch-delete']);
    $routes->post('branches/delete-batch', 'BranchesController::deleteBatch');
    $routes->post('branches/validateField/(:any)', 'BranchesController::validateField/$1');
});
