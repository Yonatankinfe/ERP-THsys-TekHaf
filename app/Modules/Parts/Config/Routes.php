<?php
/**
 * @var CodeIgniter\Router\RouteCollection $routes
 */
$routes->group(ADMIN_AREA, ['namespace' => 'App\Modules\Parts\Controllers'], static function ($routes) {
    //  Manage Parts
    $routes->group('parts', static function ($routes) {
    $routes->match(['GET', 'POST'],'/', 'PartsController::list', ['as' => 'parts-list']);
    $routes->get('new', 'PartsController::create', ['as' => 'part-new']);
    $routes->post('save', 'PartsController::save');
    $routes->get('(:num)', 'PartsController::edit/$1', ['as' => 'part-edit']);
    $routes->get('delete/(:num)', 'PartsController::delete/$1', ['as' => 'part-delete']);
    $routes->post('delete-batch', 'PartsController::deleteBatch');
    $routes->post('validateField/(:any)', 'PartsController::validateField/$1');
    // Show single item history
    $routes->get('show/(:num)', 'PartsController::show/$1', ['as' => 'part-show']);
    $routes->get('history/(:num)', 'PartsController::history/$1', ['as' => 'part-history']);    
    // Import
    $routes->get('import', 'PartsController::createImport', ['as' => 'part-import']);
    $routes->match(['GET', 'POST'],'saveImport', 'PartsController::importBatch');    
    });    
});
