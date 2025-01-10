<?php
/**
 * @var CodeIgniter\Router\RouteCollection $routes
 */
$routes->group(ADMIN_AREA, ['namespace' => 'App\Modules\Departments\Controllers'], static function ($routes) {
    //  Manage Departments
    $routes->match(['GET', 'POST'],'settings/departments', 'DepartmentsController::list', ['as' => 'departments-list']);
    $routes->get('settings/departments/new', 'DepartmentsController::create', ['as' => 'department-new']);
    $routes->post('settings/departments/save', 'DepartmentsController::save');
    $routes->get('settings/departments/(:num)', 'DepartmentsController::edit/$1', ['as' => 'department-edit']);
    $routes->get('settings/departments/(:num)/delete', 'DepartmentsController::delete/$1', ['as' => 'department-delete']);
    $routes->post('settings/departments/delete-batch', 'DepartmentsController::deleteBatch');
    $routes->post('settings/departments/validateField/(:any)', 'DepartmentsController::validateField/$1');
});
