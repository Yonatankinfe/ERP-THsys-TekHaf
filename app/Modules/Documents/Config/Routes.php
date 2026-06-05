<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Documents module routes
$routes->group(ADMIN_AREA, ['namespace' => 'App\Modules\Documents\Controllers'], static function ($routes) {
    // Document types settings routes
    $routes->post('settings/documents/documentTypeUpdate/(:any)', 'DocumentTypesController::documentTypeUpdate/$1', ['as' => 'documents-types-update']);
    $routes->post('settings/documents/documentTypeStore', 'DocumentTypesController::documentTypeStore', ['as' => 'documents-types-store']);

    $routes->get('settings/documents/documentTypesAdd', 'DocumentTypesController::documentTypesAdd', ['as' => 'documents-types-add']);
    $routes->get('settings/documents/documentTypeShow/(:any)', 'DocumentTypesController::documentTypeShow/$1', ['as' => 'documents-types-show']);
    $routes->get('settings/documents/documentTypesEdit/(:any)', 'DocumentTypesController::documentTypesEdit/$1', ['as' => 'documents-types-edit']);
    $routes->get('settings/documents/documentTypesDelete/(:any)', 'DocumentTypesController::documentTypesDelete/$1', ['as' => 'documents-types-delete']);
    $routes->post('settings/documents/documentTypeRemove/(:any)', 'DocumentTypesController::documentTypeRemove/$1', ['as' => 'documents-types-remove']);

    // Central Documents management
    $routes->get('documents', 'DocumentsController::index', ['as' => 'documents-list']);
    $routes->get('documents/add-modal', 'DocumentsController::addModal', ['as' => 'documents-add-modal']);
    $routes->post('documents/add', 'DocumentsController::add', ['as' => 'documents-add']);
    $routes->get('documents/edit/(:any)', 'DocumentsController::edit/$1', ['as' => 'documents-edit']);
    $routes->get('documents/edit-modal/(:any)', 'DocumentsController::editModal/$1', ['as' => 'documents-edit-modal']);
    $routes->get('documents/delete-modal/(:any)', 'DocumentsController::deleteModal/$1', ['as' => 'documents-delete-modal']);
    $routes->get('documents/approve-modal/(:any)', 'DocumentsController::approveModal/$1', ['as' => 'documents-approve-modal']);
    $routes->post('documents/update/(:any)', 'DocumentsController::update/$1', ['as' => 'documents-update']);
    $routes->post('documents/delete/(:any)', 'DocumentsController::delete/$1', ['as' => 'documents-delete']);
    $routes->post('documents/approve/(:any)', 'DocumentsController::approve/$1', ['as' => 'documents-approve']);
    $routes->post('documents/toggle-pin/(:any)', 'DocumentsController::togglePin/$1', ['as' => 'documents-toggle-pin']);

    // Documents reports
    $routes->match(['GET', 'POST'], 'reports/documents', 'DocumentsController::reports', ['as' => 'documents-reports-list']);
});
