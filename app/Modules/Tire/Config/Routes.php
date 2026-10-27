<?php

declare(strict_types=1);

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->group(ADMIN_AREA, ['namespace' => 'App\Modules\Tire\Controllers'], static function ($routes): void {
    $routes->get('settings/tire-setting', 'TirePolicyController::index', ['as' => 'tire-policy-settings']);
    $routes->get('settings/tire-setting/table', 'TirePolicyController::table', ['as' => 'tire-policy-table']);
    $routes->get('settings/tire-setting/add', 'TirePolicyController::add', ['as' => 'tire-policy-add']);
    $routes->post('settings/tire-setting/store', 'TirePolicyController::store', [
        'as'     => 'tire-policy-store',
        'filter' => 'csrf',
    ]);
    $routes->get('settings/tire-setting/(:any)/show', 'TirePolicyController::show/$1', ['as' => 'tire-policy-show']);
    $routes->get('settings/tire-setting/(:any)/edit', 'TirePolicyController::edit/$1', ['as' => 'tire-policy-edit']);
    $routes->post('settings/tire-setting/(:any)/update', 'TirePolicyController::update/$1', [
        'as'     => 'tire-policy-update',
        'filter' => 'csrf',
    ]);
    $routes->get('settings/tire-setting/(:any)/delete', 'TirePolicyController::deleteModal/$1', ['as' => 'tire-policy-delete-modal']);
    $routes->post('settings/tire-setting/(:any)/remove', 'TirePolicyController::remove/$1', [
        'as'     => 'tire-policy-remove',
        'filter' => 'csrf',
    ]);
    $routes->post('settings/tire-setting/(:any)/toggle', 'TirePolicyController::toggleStatus/$1', [
        'as'     => 'tire-policy-toggle',
        'filter' => 'csrf',
    ]);

    $routes->get('settings/tire-setting/positions/table', 'TirePositionController::table', ['as' => 'tire-position-table']);
    $routes->get('settings/tire-setting/positions/add', 'TirePositionController::add', ['as' => 'tire-position-add']);
    $routes->post('settings/tire-setting/positions/store', 'TirePositionController::store', [
        'as'     => 'tire-position-store',
        'filter' => 'csrf',
    ]);
    $routes->get('settings/tire-setting/positions/(:any)/show', 'TirePositionController::show/$1', ['as' => 'tire-position-show']);
    $routes->get('settings/tire-setting/positions/(:any)/edit', 'TirePositionController::edit/$1', ['as' => 'tire-position-edit']);
    $routes->post('settings/tire-setting/positions/(:any)/update', 'TirePositionController::update/$1', [
        'as'     => 'tire-position-update',
        'filter' => 'csrf',
    ]);
    $routes->get('settings/tire-setting/positions/(:any)/delete', 'TirePositionController::deleteModal/$1', ['as' => 'tire-position-delete-modal']);
    $routes->post('settings/tire-setting/positions/(:any)/remove', 'TirePositionController::remove/$1', [
        'as'     => 'tire-position-remove',
        'filter' => 'csrf',
    ]);
    $routes->post('settings/tire-setting/positions/(:any)/toggle', 'TirePositionController::toggleStatus/$1', [
        'as'     => 'tire-position-toggle',
        'filter' => 'csrf',
    ]);
});
