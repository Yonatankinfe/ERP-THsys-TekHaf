<?php
/**
 * @var CodeIgniter\Router\RouteCollection $routes
 */
$routes->group(ADMIN_AREA, ['namespace' => 'App\Modules\Banks\Controllers'], static function ($routes) {
    //  Manage Banks
    $routes->match(['get', 'post'],'settings/banks', 'BanksController::list', ['as' => 'banks-list']);
    $routes->get('settings/banks/new', 'BanksController::create', ['as' => 'bank-new']);
    $routes->post('settings/banks/save', 'BanksController::save');
    $routes->get('settings/banks/(:num)', 'BanksController::edit/$1', ['as' => 'bank-edit']);
    $routes->get('settings/banks/(:num)/delete', 'BanksController::delete/$1', ['as' => 'bank-delete']);
    $routes->post('settings/banks/delete-batch', 'BanksController::deleteBatch');
    $routes->post('settings/banks/validateField/(:any)', 'BanksController::validateField/$1');
});
