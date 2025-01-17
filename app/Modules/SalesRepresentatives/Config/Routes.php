<?php
/**
 * @var CodeIgniter\Router\RouteCollection $routes
 */
$routes->group(ADMIN_AREA, ['namespace' => 'App\Modules\SalesRepresentatives\Controllers'], static function ($routes) {
    //  Manage Items
    $routes->match(['GET', 'POST'],'settings/salesrep', 'SalesRepresentativeController::list', ['as' => 'salesrep-list']);
    $routes->get('settings/salesrep/new', 'SalesRepresentativeController::create', ['as' => 'salesrep-new']);
    $routes->post('settings/salesrep/save', 'SalesRepresentativeController::save');
    $routes->get('settings/salesrep/(:num)', 'SalesRepresentativeController::edit/$1', ['as' => 'salesrep-edit']);
    $routes->get('settings/salesrep/(:num)/delete', 'SalesRepresentativeController::delete/$1', ['as' => 'salesrep-delete']);
    $routes->post('settings/salesrep/delete-batch', 'SalesRepresentativeController::deleteBatch');
    $routes->post('settings/salesrep/validateField/(:any)', 'SalesRepresentativeController::validateField/$1');
});
