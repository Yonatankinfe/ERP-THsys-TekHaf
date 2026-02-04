<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->group(ADMIN_AREA, ['namespace' => 'App\Modules\Branches\Controllers'], static function ($routes) {
   
    $routes->match(['GET', 'POST'], 'settings/branches', 'BranchesController::list', ['as' => 'branches-list']);
    $routes->get('settings/branches/new', 'BranchesController::create', ['as' => 'branch-new']);
    $routes->get('settings/branches/show/(:any)', 'BranchesController::show/$1', ['as' => 'branch-show']);
    $routes->get('settings/branches/edit/(:any)', 'BranchesController::edit/$1', ['as' => 'branch-edit']);
    $routes->get('settings/branches/approvalform/(:any)', 'BranchesController::approvalForm/$1', ['as' => 'branch-approvalform']);
    $routes->get('settings/branches/requestForm/(:any)?', 'BranchesController::requestForm/$1', ['as' => 'branch-requestform']);
    $routes->get('settings/branches/backtodraftform/(:any)', 'BranchesController::backToDraftForm/$1', ['as' => 'branch-backtodraftform']);
    $routes->get('settings/branches/rejectedform/(:any)?', 'BranchesController::rejectedForm/$1', ['as' => 'branch-rejectedform']);
    $routes->get('settings/branches/(:num)/delete', 'BranchesController::delete/$1', ['as' => 'branch-delete']);
    $routes->post('settings/branches/request-approval-show/(:any)', 'BranchesController::requestApprovalShow/$1', ['as' => 'branch-requestapprovalshow']);
    $routes->post('settings/branches/request-approval/(:any)', 'BranchesController::requestApproval/$1');
    $routes->post('settings/branches/approve/(:any)', 'BranchesController::approve/$1');
    $routes->post('settings/branches/rejected/(:any)', 'BranchesController::rejected/$1');
    $routes->post('settings/branches/backtodraft/(:any)', 'BranchesController::backToDraft/$1');
    $routes->post('settings/branches/save', 'BranchesController::save');
    $routes->post('settings/branches/delete-batch', 'BranchesController::deleteBatch');
    $routes->post('settings/branches/validateField/(:any)', 'BranchesController::validateField/$1');
});
