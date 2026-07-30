<?php

use CodeIgniter\Router\RouteCollection;

 $routes->group(ADMIN_AREA, ['namespace' => 'App\Modules\Bsc\Controllers'], static function ($routes) {
    
    // BSC Settings group
    $routes->group('settings/bsc', static function ($routes) {
        
        // BSC Settings landing page
        $routes->match(['GET', 'POST'],'/', 'BscSettingsController::list', ['as' => 'bsc-settings']);

        
            $routes->post('reorder', 'BscSettingsController::updatePerspectiveOrder', ['as' => 'bsc-perspective-reorder']);
            $routes->get('add', 'BscSettingsController::addPerspective', ['as' => 'bsc-perspective-add']);
            $routes->post('store', 'BscSettingsController::storePerspective', ['as' => 'bsc-perspective-store']);
            $routes->get('show/(:num)', 'BscSettingsController::showPerspective/$1', ['as' => 'bsc-perspective-show']);
            $routes->get('edit/(:num)', 'BscSettingsController::editPerspective/$1', ['as' => 'bsc-perspective-edit']);
            $routes->post('update/(:num)', 'BscSettingsController::updatePerspective/$1', ['as' => 'bsc-perspective-update']);
            $routes->get('delete/(:num)', 'BscSettingsController::deletePerspective/$1', ['as' => 'bsc-perspective-delete']);
            $routes->post('remove/(:num)', 'BscSettingsController::removePerspective/$1', ['as' => 'bsc-perspective-remove']);
            $routes->post('toggle/(:num)', 'BscSettingsController::togglePerspective/$1', ['as' => 'bsc-perspective-toggle']);
    });
});