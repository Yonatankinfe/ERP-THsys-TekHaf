<?php

use CodeIgniter\Router\RouteCollection;

 $routes->group(ADMIN_AREA, ['namespace' => 'App\Modules\Bsc\Controllers'], static function ($routes) {

    // BSC Settings landing page
    $routes->get('settings/bsc', 'BscSettingsController::list', ['as' => 'bsc-settings']);

    // Perspective CRUD
    $routes->post('settings/bsc/perspectives/reorder', 'BscSettingsController::updatePerspectiveOrder');
    $routes->get('settings/bsc/perspectives/add', 'BscSettingsController::addPerspective');
    $routes->post('settings/bsc/perspectives/store', 'BscSettingsController::storePerspective');
    $routes->get('settings/bsc/perspectives/show/(:num)', 'BscSettingsController::showPerspective/$1');
    $routes->get('settings/bsc/perspectives/edit/(:num)', 'BscSettingsController::editPerspective/$1');
    $routes->post('settings/bsc/perspectives/update/(:num)', 'BscSettingsController::updatePerspective/$1');
    $routes->get('settings/bsc/perspectives/delete/(:num)', 'BscSettingsController::deletePerspective/$1');
    $routes->post('settings/bsc/perspectives/remove/(:num)', 'BscSettingsController::removePerspective/$1');
    $routes->post('settings/bsc/perspectives/toggle/(:num)', 'BscSettingsController::togglePerspective/$1');
});