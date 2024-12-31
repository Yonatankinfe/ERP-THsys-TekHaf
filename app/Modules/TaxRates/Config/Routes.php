<?php
/**
 * @var CodeIgniter\Router\RouteCollection $routes
 */
$routes->group(ADMIN_AREA, ['namespace' => 'App\Modules\TaxRates\Controllers'], static function ($routes) {
    //  Manage TaxRates
    $routes->match(['get', 'post'],'settings/tax-rates', 'TaxRatesController::list', ['as' => 'taxrates-list']);
    $routes->get('settings/tax-rates/new', 'TaxRatesController::create', ['as' => 'taxrate-new']);
    $routes->post('settings/tax-rates/save', 'TaxRatesController::save');
    $routes->get('settings/tax-rates/(:num)', 'TaxRatesController::edit/$1', ['as' => 'taxrate-edit']);
    $routes->get('settings/tax-rates/(:num)/delete', 'TaxRatesController::delete/$1', ['as' => 'taxrate-delete']);
    $routes->post('settings/tax-rates/validateField/(:any)', 'TaxRatesController::validateField/$1');
});
