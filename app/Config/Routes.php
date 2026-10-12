<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');


$routes->group(ADMIN_AREA . '/settings', static function ($routes) {
    $routes->get('documents', '\App\Modules\Documents\Controllers\DocumentsSettingsController::index');
    $routes->post('documents', '\App\Modules\Documents\Controllers\DocumentsSettingsController::save');
});