<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');


// Serve module CSS/JS files from Modules/*/Views/static/
$routes->get(
    'assets/module/(:segment)/(:segment)/(:segment)',
    'ModuleAssetController::serve/$1/$2/$3',
    ['as' => 'module-asset']
);

$routes->group(ADMIN_AREA . '/settings', static function ($routes) {
    $routes->get('documents', '\App\Modules\Documents\Controllers\DocumentsSettingsController::index');
    $routes->post('documents', '\App\Modules\Documents\Controllers\DocumentsSettingsController::save');
});