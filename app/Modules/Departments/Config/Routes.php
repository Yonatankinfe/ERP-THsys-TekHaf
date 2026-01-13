<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->group(ADMIN_AREA, ['namespace' => 'App\Modules\Departments\Controllers'], static function ($routes) {
   
    $routes->match(['GET', 'POST'], 'settings/departments', 'DepartmentsController::list', ['as' => 'departments-list']);
    $routes->get('settings/departments/new', 'DepartmentsController::create', ['as' => 'department-new']);
    $routes->get('settings/departments/show/(:any)', 'DepartmentsController::show/$1', ['as' => 'department-show']);

    $routes->get('settings/departments/edit/(:any)', 'DepartmentsController::edit/$1', ['as' => 'department-edit']);
    
    $routes->post('settings/departments/request-approval/(:any)', 'DepartmentsController::requestApproval/$1');

    $routes->post('settings/departments/approve/(:any)', 'DepartmentsController::approve/$1');
    $routes->post('settings/departments/rejected/(:any)', 'DepartmentsController::rejected/$1');
    $routes->post('settings/departments/backtodraft/(:any)', 'DepartmentsController::backToDraft/$1');

    //htmx form display form
    $routes->get('settings/departments/approvalform/(:any)', 'DepartmentsController::approvalForm/$1', ['as' => 'department-approvalform']);
    $routes->get('settings/departments/backtodraftform/(:any)', 'DepartmentsController::backToDraftForm/$1', ['as' => 'department-backtodraftform']);
    $routes->get('settings/departments/rejectedform/(:any)?', 'DepartmentsController::rejectedForm/$1', ['as' => 'department-rejectedform']);
    $routes->get('settings/departments/requestform/(:any)?', 'DepartmentsController::requestForm/$1', ['as' => 'department-requestform']);

    $routes->post('settings/departments/save', 'DepartmentsController::save');
    $routes->get('settings/departments/(:num)/delete', 'DepartmentsController::delete/$1', ['as' => 'department-delete']);
    $routes->post('settings/departments/delete-batch', 'DepartmentsController::deleteBatch');
    $routes->post('settings/departments/validateField/(:any)', 'DepartmentsController::validateField/$1');
    
    $routes->get('settings/departments/getDepartmentsList', 'DepartmentsController::getDepartmentsList', ['as' => 'departments-list-json']);
});
