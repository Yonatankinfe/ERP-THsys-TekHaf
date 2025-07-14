<?php
/**
 * @var CodeIgniter\Router\RouteCollection $routes
 */
$routes->group(ADMIN_AREA, ['namespace' => 'App\Modules\Parts\Controllers'], static function ($routes) {
    //  Manage Parts
    $routes->match(['GET', 'POST'],'parts', 'PartsController::list', ['as' => 'parts-list']);
    $routes->get('parts/new', 'PartsController::create', ['as' => 'part-new']);
    $routes->post('parts/save', 'PartsController::save');
    $routes->get('parts/(:num)', 'PartsController::edit/$1', ['as' => 'part-edit']);
    $routes->get('parts/(:num)/delete', 'PartsController::delete/$1', ['as' => 'part-delete']);
    $routes->post('parts/delete-batch', 'PartsController::deleteBatch');
    $routes->post('parts/validateField/(:any)', 'PartsController::validateField/$1');

    $routes->get('parts/show/(:num)', 'PartsController::show/$1', ['as' => 'part-show']);
    $routes->get('parts/history/(:num)', 'PartsController::history/$1', ['as' => 'part-history']);

    $routes->get('parts/import', 'PartsController::createImport', ['as' => 'part-import']);
    //$routes->post('parts/saveImport', 'PartsController::importBatch');
    $routes->match(['GET', 'POST'],'parts/saveImport', 'PartsController::importBatch');
});
