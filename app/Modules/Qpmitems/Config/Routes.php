<?php
/**
 * @var CodeIgniter\Router\RouteCollection $routes
 */
$routes->group(ADMIN_AREA, ['namespace' => 'App\Modules\Qpmitems\Controllers'], static function ($routes) {
    //  Manage Qpmitems
    $routes->match(['get', 'post'],'settings/qpmitems', 'QpmitemsController::list', ['as' => 'qpmitems-list']);
    $routes->get('settings/qpmitems/new', 'QpmitemsController::create', ['as' => 'qpmitem-new']);
    $routes->post('settings/qpmitems/save', 'QpmitemsController::save');
    $routes->get('settings/qpmitems/(:num)', 'QpmitemsController::edit/$1', ['as' => 'qpmitem-edit']);
    $routes->get('settings/qpmitems/(:num)/delete', 'QpmitemsController::delete/$1', ['as' => 'qpmitem-delete']);
    $routes->post('settings/qpmitems/delete-batch', 'QpmitemsController::deleteBatch');
    $routes->post('settings/qpmitems/validateField/(:any)', 'QpmitemsController::validateField/$1');
});
