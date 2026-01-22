<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Documents module routes
$routes->group(ADMIN_AREA, ['namespace' => 'App\Modules\Documents\Controllers'], static function ($routes) {
    $routes->post('settings/documents/documentTypeUpdate/(:any)', 'DocumentTypesController::documentTypeUpdate/$1');
    $routes->post('settings/documents/documentTypeStore', 'DocumentTypesController::documentTypeStore');

    $routes->get('settings/documents/documentTypesAdd', 'DocumentTypesController::documentTypesAdd');
    $routes->get('settings/documents/documentTypeShow/(:any)', 'DocumentTypesController::documentTypeShow/$1');
    $routes->get('settings/documents/documentTypesEdit/(:any)', 'DocumentTypesController::documentTypesEdit/$1');
    $routes->get('settings/documents/documentTypesDelete/(:any)', 'DocumentTypesController::documentTypesDelete/$1');
    $routes->post('settings/documents/documentTypeRemove/(:any)', 'DocumentTypesController::documentTypeRemove/$1');

    // Central Documents management
    $routes->get('documents', 'DocumentsController::index');
    $routes->get('documents/edit/(:any)', 'DocumentsController::edit/$1');
    $routes->get('documents/edit-modal/(:any)', 'DocumentsController::editModal/$1');
    $routes->get('documents/delete-modal/(:any)', 'DocumentsController::deleteModal/$1');
    $routes->post('documents/update/(:any)', 'DocumentsController::update/$1');
    $routes->post('documents/delete/(:any)', 'DocumentsController::delete/$1');
});
